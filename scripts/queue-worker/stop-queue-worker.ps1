<#
.SYNOPSIS
    Stops the LaravelQueueWorker scheduled task and its worker child.
.DESCRIPTION
    Stops the task and waits for the worker process to terminate.
    Does not kill unrelated PHP processes.
#>

$ErrorActionPreference = 'Stop'
$TaskName = 'LaravelQueueWorker'

try {
    $task = Get-ScheduledTask -TaskName $TaskName -ErrorAction Stop
} catch {
    Write-Host "Task '$TaskName' not found. Nothing to stop." -ForegroundColor Yellow
    exit 1
}

if ($task.State -eq 'Running') {
    Write-Host "Stopping task '$TaskName'..." -ForegroundColor Yellow
    Stop-ScheduledTask -TaskName $TaskName | Out-Null
    Start-Sleep -Seconds 3

    # Verify all worker children are gone
    $remaining = Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" | Where-Object {
        $_.CommandLine -like '*artisan*queue:work*'
    }
    $count = @($remaining).Count
    if ($count -gt 0) {
        Write-Host "Warning: $count worker process(es) still running. Forcing termination..." -ForegroundColor Yellow
        $remaining | ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }
    }
    Write-Host "Task '$TaskName' stopped." -ForegroundColor Green
} else {
    Write-Host "Task '$TaskName' is not running (state: $($task.State))." -ForegroundColor Yellow
}
