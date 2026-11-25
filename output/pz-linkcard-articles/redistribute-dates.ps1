param([string]$ApplicationPassword, [string]$ArtifactDirectory)
$ErrorActionPreference='Stop'
$base='https://popozure.xsrv.jp/develop/wp-json/wp/v2'
$auth=[Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes('Develop Poster:'+$ApplicationPassword))
$headers=@{Authorization='Basic '+$auth}
$posts=Invoke-RestMethod -Uri ($base+'/posts?context=edit&status=publish,future,draft,pending,private&after=2025-12-31T23:59:59&before=2026-11-25T23:59:59&orderby=date&order=asc&per_page=100') -Headers $headers
if($posts.Count -ne 17){throw 'Target count changed'}
$backup=Join-Path $ArtifactDirectory 'before-date-redistribution.json'
if(Test-Path -LiteralPath $backup){throw 'Backup already exists; inspect before retrying'}
ConvertTo-Json -InputObject $posts -Depth 30 | Set-Content -LiteralPath $backup -Encoding UTF8
$start=[datetime]::ParseExact('2026-01-01T00:00:00','yyyy-MM-ddTHH:mm:ss',$null)
$end=[datetime]::ParseExact('2026-11-25T19:00:00','yyyy-MM-ddTHH:mm:ss',$null)
$changes=@()
for($i=0;$i -lt $posts.Count;$i++){
    $post=$posts[$i]
    $newDate=$start.AddSeconds([math]::Round(($end-$start).TotalSeconds*$i/($posts.Count-1))).ToString('yyyy-MM-ddTHH:mm:ss')
    $body=@{date=$newDate;status=$post.status}|ConvertTo-Json
    $updated=Invoke-RestMethod -Method Post -Uri ($base+'/posts/'+$post.id) -Headers $headers -ContentType 'application/json; charset=utf-8' -Body ([Text.Encoding]::UTF8.GetBytes($body))
    if($updated.date -ne $newDate -or $updated.status -ne $post.status){throw ('Date verification failed: '+$post.id)}
    $changes += [pscustomobject]@{id=$post.id;before=$post.date;after=$updated.date;oldUrl=$post.link;newUrl=$updated.link;status=$updated.status}
    ConvertTo-Json -InputObject @($changes) -Depth 5 | Set-Content -LiteralPath (Join-Path $ArtifactDirectory 'date-redistribution.json') -Encoding UTF8
    Write-Output ($post.id.ToString()+' '+$updated.date+' '+$updated.status)
}
foreach($post in $posts){
    $content=$post.content.raw
    foreach($change in $changes){if($change.oldUrl -ne $change.newUrl){$content=$content.Replace($change.oldUrl,$change.newUrl)}}
    if($content -ne $post.content.raw){
        $body=@{content=$content}|ConvertTo-Json
        $null=Invoke-RestMethod -Method Post -Uri ($base+'/posts/'+$post.id) -Headers $headers -ContentType 'application/json; charset=utf-8' -Body ([Text.Encoding]::UTF8.GetBytes($body))
    }
}
$records=Get-Content -LiteralPath (Join-Path $ArtifactDirectory 'published.json') -Raw -Encoding UTF8|ConvertFrom-Json
foreach($record in $records){
    $change=$changes|Where-Object {$_.id -eq $record.postId}|Select-Object -First 1
    $record.url=$change.newUrl
    $check=Invoke-RestMethod -Uri ($base+'/posts/'+$record.postId+'?context=edit') -Headers $headers
    if([regex]::Matches($check.content.raw,'\[blogcard url="').Count -ne 4){throw 'Missing link cards'}
    foreach($oldChange in $changes){if($oldChange.oldUrl -ne $oldChange.newUrl -and $check.content.raw.Contains($oldChange.oldUrl)){throw 'Old URL remains'}}
    $page=Invoke-WebRequest -UseBasicParsing -Uri ($record.url+'?date-verify='+[DateTimeOffset]::UtcNow.ToUnixTimeMilliseconds())
    if($page.StatusCode -ne 200){throw 'Public page failed'}
}
ConvertTo-Json -InputObject $records -Depth 6|Set-Content -LiteralPath (Join-Path $ArtifactDirectory 'published.json') -Encoding UTF8
Write-Output 'All dates, statuses, article URLs and related-card URLs verified.'
