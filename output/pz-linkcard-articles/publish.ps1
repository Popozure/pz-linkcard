param([Parameter(Mandatory=$true)][string]$ApplicationPassword)
$ErrorActionPreference = 'Stop'
$base = 'https://popozure.xsrv.jp/develop/wp-json/wp/v2'
$auth = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes('Develop Poster:' + $ApplicationPassword))
$headers = @{ Authorization = 'Basic ' + $auth }
$articles = Get-Content -LiteralPath (Join-Path $PSScriptRoot 'articles.json') -Raw -Encoding UTF8 | ConvertFrom-Json
$manifestPath = Join-Path $PSScriptRoot 'published.json'
$records = @()
if (Test-Path -LiteralPath $manifestPath) { $records = Get-Content -LiteralPath $manifestPath -Raw -Encoding UTF8 | ConvertFrom-Json }
function Save-Records { ConvertTo-Json -InputObject @($records) -Depth 6 | Set-Content -LiteralPath $manifestPath -Encoding UTF8 }
function Send-Json($uri, $body) {
    Invoke-RestMethod -Method Post -Uri $uri -Headers $headers -ContentType 'application/json; charset=utf-8' -Body ([Text.Encoding]::UTF8.GetBytes(($body | ConvertTo-Json -Depth 8)))
}
for ($i = 0; $i -lt $articles.Count; $i++) {
    $article = $articles[$i]
    $record = @($records | Where-Object { $_.slug -eq $article.slug }) | Select-Object -First 1
    if (!$record) {
        $record = [pscustomobject]@{ slug=$article.slug; title=$article.title; mediaId=0; postId=0; url=''; verified=$false }
        $records += $record
    }
    if (!$record.mediaId) {
        $imagePath = Join-Path $PSScriptRoot ('images/{0:d2}.png' -f ($i + 1))
        $uploadHeaders = @{ Authorization = 'Basic ' + $auth; 'Content-Disposition' = ('attachment; filename="' + $article.slug + '.png"') }
        $existingMedia = Invoke-RestMethod -Uri ($base + '/media?slug=' + $article.slug) -Headers $headers
        if ($existingMedia.Count -gt 0) { $media = $existingMedia[0] } else { $media = Invoke-RestMethod -Method Post -Uri ($base + '/media') -Headers $uploadHeaders -ContentType 'image/png' -InFile $imagePath }
        $record.mediaId = $media.id
        Save-Records
        $null = Send-Json ($base + '/media/' + $record.mediaId) @{ title=$article.title; alt_text=$article.alt; description='Pz-LinkCard紹介記事用のAI生成イメージイラスト。実際の操作画面ではありません。' }
    }
    if (!$record.postId) {
        $source = '<hr><p>関連情報：<a href="https://wordpress.org/plugins/pz-linkcard/">Pz-LinkCardの公式配布ページ</a>。設定項目や画面の表記は利用中のバージョンにより異なる場合があります。</p>'
        $post = Send-Json ($base + '/posts') @{ title=$article.title; slug=$article.slug; content=($article.content + $source); excerpt=$article.excerpt; featured_media=$record.mediaId; status='draft' }
        $record.postId = $post.id
        Save-Records
    }
    $draft = Invoke-RestMethod -Uri ($base + '/posts/' + $record.postId + '?context=edit') -Headers $headers
    if ($draft.featured_media -ne $record.mediaId -or $draft.title.raw -ne $article.title -or $draft.content.raw.Length -lt 500) { throw ('Draft validation failed: ' + $article.slug) }
    if ($draft.status -ne 'publish') { $null = Send-Json ($base + '/posts/' + $record.postId) @{ status='publish' } }
    $check = Invoke-RestMethod -Uri ($base + '/posts/' + $record.postId)
    $mediaCheck = Invoke-RestMethod -Uri ($base + '/media/' + $record.mediaId)
    if ($check.status -ne 'publish' -or $check.featured_media -ne $record.mediaId -or !$mediaCheck.source_url) { throw ('Published validation failed: ' + $article.slug) }
    $page = Invoke-WebRequest -UseBasicParsing -Uri $check.link
    if ($page.StatusCode -ne 200 -or !$page.Content.Contains($article.title)) { throw ('Public page validation failed: ' + $article.slug) }
    $record.url = $check.link
    $record.verified = $true
    Save-Records
    Write-Output ('Published and verified: ' + $record.postId + ' ' + $article.title)
}
