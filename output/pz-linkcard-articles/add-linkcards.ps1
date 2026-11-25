param([Parameter(Mandatory=$true)][string]$ApplicationPassword, [Parameter(Mandatory=$true)][string]$ArtifactDirectory)
$ErrorActionPreference = 'Stop'
$base = 'https://popozure.xsrv.jp/develop/wp-json/wp/v2'
$auth = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes('Develop Poster:' + $ApplicationPassword))
$headers = @{ Authorization = 'Basic ' + $auth }
$records = Get-Content -LiteralPath (Join-Path $ArtifactDirectory 'published.json') -Raw -Encoding UTF8 | ConvertFrom-Json
$related = @(@(1,2,4), @(0,4,9), @(8,6,9), @(5,7,6), @(5,1,9), @(4,7,6), @(7,2,9), @(6,3,9), @(1,2,4), @(6,7,8))
$backupPath = Join-Path $ArtifactDirectory 'before-linkcards.json'
$backups = @()
if (Test-Path -LiteralPath $backupPath) { $backups = Get-Content -LiteralPath $backupPath -Raw -Encoding UTF8 | ConvertFrom-Json }
$results = @()
for ($i = 0; $i -lt $records.Count; $i++) {
    $record = $records[$i]
    $live = Invoke-RestMethod -Uri ($base + '/posts/' + $record.postId + '?context=edit') -Headers $headers
    $prior = $backups | Where-Object { $_.id -eq $record.postId } | Select-Object -First 1
    if (!$prior) {
        $backups += [pscustomobject]@{ id=$record.postId; content=$live.content.raw }
        ConvertTo-Json -InputObject @($backups) -Depth 5 | Set-Content -LiteralPath $backupPath -Encoding UTF8
    }
    $content = [regex]::Replace($live.content.raw, '(?s)<!-- pz-related-start -->.*?<!-- pz-related-end -->', '')
    $headings = [regex]::Matches($content, '<h2>')
    if ($headings.Count -lt 4) { throw ('Insufficient sections: ' + $record.postId) }
    for ($j = 2; $j -ge 0; $j--) {
        $target = $records[$related[$i][$j]]
        $card = '<!-- pz-related-start --><p>関連記事：' + $target.title + '</p>' + "`n" + '[blogcard url="' + $target.url + '"]' + "`n" + '<!-- pz-related-end -->'
        $content = $content.Insert($headings[$j+1].Index, $card)
    }
    $content += '<!-- pz-related-start --><h2>公式配布ページ</h2><p>プラグインの概要や配布情報は、WordPress.orgのページでも確認できます。</p>' + "`n" + '[blogcard url="https://wordpress.org/plugins/pz-linkcard/"]' + "`n" + '<!-- pz-related-end -->'
    $body = @{ content=$content } | ConvertTo-Json -Depth 4
    $null = Invoke-RestMethod -Method Post -Uri ($base + '/posts/' + $record.postId) -Headers $headers -ContentType 'application/json; charset=utf-8' -Body ([Text.Encoding]::UTF8.GetBytes($body))
    $verify = Invoke-RestMethod -Uri ($base + '/posts/' + $record.postId + '?context=edit') -Headers $headers
    $rawCount = [regex]::Matches($verify.content.raw, '\[blogcard url="').Count
    $page = Invoke-WebRequest -UseBasicParsing -Uri ($record.url + '?pz-card-check=' + [DateTimeOffset]::UtcNow.ToUnixTimeMilliseconds())
    $htmlCount = [regex]::Matches($page.Content, 'id="pz-lkc-[^"]+"').Count
    if ($rawCount -ne 4 -or $htmlCount -lt 4 -or $page.Content.Contains('[blogcard url="')) { throw ('Card rendering failed for ' + $record.postId + ': raw=' + $rawCount + ', html=' + $htmlCount) }
    if ($verify.featured_media -ne $record.mediaId -or $verify.status -ne 'publish') { throw 'Post metadata changed unexpectedly' }
    $results += [pscustomobject]@{ id=$record.postId; title=$record.title; cards=$rawCount; rendered=$htmlCount }
    ConvertTo-Json -InputObject @($results) -Depth 4 | Set-Content -LiteralPath (Join-Path $ArtifactDirectory 'linkcard-results.json') -Encoding UTF8
    Write-Output ('Verified ' + $record.postId + ': ' + $htmlCount + ' link cards')
}
