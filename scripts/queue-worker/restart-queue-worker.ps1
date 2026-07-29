<#
.SYNOPSIS
    Restarts the LaravelQueueWorker and issues artisan queue:restart.
.DESCRIPTION
    Signals a graceful restart via queue:restart, stops the task,
    then starts it again and confirms a new worker PID.
#>

$ErrorActionPreference = 'Stop'
$TaskName = 'LaravelQueueWorker'

try {
    $task = Get-ScheduledTask -TaskName $TaskName -ErrorAction Stop
} catch {
    Write-Host "Task '$TaskName' not found. Run install-queue-worker.ps1 first." -ForegroundColor Red
    exit 1
}

# Record old PIDs
$oldWorkers = Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" | Where-Object {
    $_.CommandLine -like '*artisan*queue:work*'
}
$oldPids = @($oldWorkers | ForEach-Object { $_.ProcessId })
Write-Host "Old worker PIDs: $(if ($oldPids.Count -eq 0) { 'none' } else { $oldPids -join ', ' })" -ForegroundColor Cyan

# Signal graceful restart
$projectRoot = Resolve-Path (Join-Path $PSScriptRoot '..\..')
Write-Host "Issuing php artisan queue:restart..." -ForegroundColor Yellow
php (Join-Path $projectRoot 'artisan') queue:restart 2>&1 | ForEach-Object { Write-Host "  $_" }

Start-Sleep -Seconds 3

# Stop the task (which also kills the wrapper)
if ($task.State -eq 'Running') {
    Write-Host "Stopping task..." -ForegroundColor Yellow
    Stop-ScheduledTask -TaskName $TaskName | Out-Null
    Start-Sleep -Seconds 3
}

# Start it again
Write-Host "Starting task..." -ForegroundColor Yellow
Start-ScheduledTask -TaskName $TaskName | Out-Null
Start-Sleep -Seconds 5

# Verify new worker
$newWorkers = Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" | Where-Object {
    $_.CommandLine -like '*artisan*queue:work*'
}
$newPids = @($newWorkers | ForEach-Object { $_.ProcessId })
Write-Host "New worker PIDs: $(if ($newPids.Count -eq 0) { 'none' } else { $newPids -join ', ' })" -ForegroundColor Cyan

if ($newPids.Count -eq 0) {
    Write-Host "WARNING: No worker process after restart." -ForegroundColor Red
    exit 1
}

if ($newPids.Count -gt 1) {
    Write-Host "WARNING: Multiple worker processes detected ($($newPids.Count))." -ForegroundColor Yellow
}

Write-Host "Task '$TaskName' restarted successfully." -ForegroundColor Green
exit 0
