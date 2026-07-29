<#
.SYNOPSIS
    Rotates queue worker log files to prevent unlimited growth.
    Archive logs older than 7 days and keep 4 weeks of history.
.NOTES
    Schedule this via Windows Task Scheduler to run weekly.
    On Linux, use logrotate instead (see comments at bottom).
#>

$LogDir      = Resolve-Path "$PSScriptRoot\..\storage\logs"
$MaxAgeDays  = 7
$RetainWeeks = 4

$logs = @(
    'queue-worker.log'
    'supervisor-queue-worker.log'
)

foreach ($log in $logs) {
    $logPath = Join-Path $LogDir $log
    if (-not (Test-Path $logPath)) { continue }

    $dateStamp = Get-Date -Format 'yyyy-MM-dd'
    $archiveName = "${log}.${dateStamp}.zip"
    $archivePath = Join-Path $LogDir $archiveName

    # Compress current log
    Compress-Archive -Path $logPath -DestinationPath $archivePath -Force

    # Truncate the original file
    Set-Content -Path $logPath -Value $null

    Write-Host "Rotated: $log -> $archiveName" -ForegroundColor Green
}

# Purge archives older than RetainWeeks weeks
$cutoff = (Get-Date).AddDays(-($RetainWeeks * 7))
Get-ChildItem -Path $LogDir -Filter 'queue-worker.log.*.zip' | Where-Object {
    $_.LastWriteTime -lt $cutoff
} | Remove-Item -Force

Write-Host "Log rotation complete. Archives kept: $RetainWeeks weeks" -ForegroundColor Cyan

<#
# Linux logrotate equivalent — save as /etc/logrotate.d/laravel-queue
/var/www/your-project/storage/logs/queue-worker.log {
    daily
    rotate 30
    compress
    delaycompress
    missingok
    notifempty
    copytruncate
}
#>
