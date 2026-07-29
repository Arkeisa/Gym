<#
.SYNOPSIS
    Removes the LaravelQueueWorker scheduled task.
.DESCRIPTION
    Stops the task, unregisters it, and confirms removal.
    Preserves all application data, queue records, and logs.
#>

$ErrorActionPreference = 'Stop'
$TaskName = 'LaravelQueueWorker'

try {
    $task = Get-ScheduledTask -TaskName $TaskName -ErrorAction Stop
} catch {
    Write-Host "Task '$TaskName' not found. Nothing to uninstall." -ForegroundColor Yellow
    exit 0
}

if ($task.State -eq 'Running') {
    Write-Host "Stopping task '$TaskName'..." -ForegroundColor Yellow
    Stop-ScheduledTask -TaskName $TaskName | Out-Null
    Start-Sleep -Seconds 3
}

Write-Host "Unregistering task '$TaskName'..." -ForegroundColor Yellow
Unregister-ScheduledTask -TaskName $TaskName -Confirm:$false

# Verify removal
$check = Get-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue
if ($check) {
    Write-Host "Failed to remove task '$TaskName'." -ForegroundColor Red
    exit 1
}

Write-Host "Task '$TaskName' has been removed." -ForegroundColor Green
Write-Host "Application data, queue records, and logs were preserved." -ForegroundColor Cyan
exit 0
