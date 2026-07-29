<#
.SYNOPSIS
    Restarts the queue worker after a deployment.
    Call this at the end of your deployment pipeline.
#>

$ErrorActionPreference = 'SilentlyContinue'
$TaskName = 'LaravelQueueWorker'

Write-Host "=== Post-deployment Queue Restart ===" -ForegroundColor Cyan

# 1. Run migrations
Write-Host "Running migrations..." -ForegroundColor Yellow
php "$PSScriptRoot\..\artisan" migrate --force
if ($LASTEXITCODE -ne 0) {
    Write-Error "Migration failed."
    exit 1
}

# 2. Clear old cached config
Write-Host "Clearing cache..." -ForegroundColor Yellow
php "$PSScriptRoot\..\artisan" optimize:clear

# 3. Restart queue worker if scheduled task exists
$task = Get-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue
if ($task) {
    Write-Host "Restarting queue worker task..." -ForegroundColor Yellow
    Stop-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue
    Start-Sleep -Seconds 2
    Start-ScheduledTask -TaskName $TaskName
    Write-Host "Queue worker restarted." -ForegroundColor Green
} else {
    Write-Host "No scheduled task found. Skipping worker restart." -ForegroundColor Yellow
    Write-Host "Run scripts\queue-worker\install-queue-worker.ps1 if needed." -ForegroundColor Yellow
}

# 4. Restart queue worker on Supervisor/Linux
if (Get-Command supervisorctl -ErrorAction SilentlyContinue) {
    supervisorctl restart laravel-queue-worker:*
}

if (Get-Command systemctl -ErrorAction SilentlyContinue) {
    systemctl restart queue-worker.service
}

Write-Host "=== Post-deployment steps complete ===" -ForegroundColor Green
