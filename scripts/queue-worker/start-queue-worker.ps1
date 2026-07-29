<#
.SYNOPSIS
    Starts the LaravelQueueWorker scheduled task.
.DESCRIPTION
    Verifies the task and its Action paths exist, then starts it.
    Waits briefly and confirms a worker process is running.
.EXAMPLE
    .\scripts\queue-worker\start-queue-worker.ps1
#>

$ErrorActionPreference = 'Stop'
$TaskName = 'LaravelQueueWorker'

try {
    $task = Get-ScheduledTask -TaskName $TaskName -ErrorAction Stop
} catch {
    Write-Host "Task '$TaskName' not found. Run install-queue-worker.ps1 first." -ForegroundColor Red
    exit 1
}

# Verify all Action paths exist
$allPathsValid = $true
foreach ($action in $task.Actions) {
    $executeOk = Test-Path $action.Execute
    $workDirOk = Test-Path $action.WorkingDirectory
    if (-not $executeOk) {
        Write-Host "  Execute path MISSING: $($action.Execute)" -ForegroundColor Red
        $allPathsValid = $false
    }
    if (-not $workDirOk) {
        Write-Host "  WorkingDirectory MISSING: $($action.WorkingDirectory)" -ForegroundColor Red
        $allPathsValid = $false
    }
}

if (-not $allPathsValid) {
    Write-Host "One or more Action paths are invalid. Re-run install-queue-worker.ps1 -Force." -ForegroundColor Red
    exit 1
}

Write-Host "Starting task '$TaskName'..." -ForegroundColor Yellow
Start-ScheduledTask -TaskName $TaskName | Out-Null

Start-Sleep -Seconds 3

# Verify worker process exists
$workerPid = $null
$workers = Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" | Where-Object {
    $_.CommandLine -like '*artisan*queue:work*'
}
$workerCount = @($workers).Count

if ($workerCount -eq 0) {
    Write-Host "WARNING: No worker process detected after starting the task." -ForegroundColor Red
    Write-Host "Check the worker log: storage\logs\queue-worker-windows.log" -ForegroundColor Yellow
    Write-Host "Check LastTaskResult:" -ForegroundColor Yellow
    try { Get-ScheduledTaskInfo -TaskName $TaskName | Format-List LastRunTime, LastTaskResult } catch {}
    exit 1
}

Write-Host "Task '$TaskName' is running." -ForegroundColor Green
Write-Host "Worker processes found: $workerCount" -ForegroundColor Green
foreach ($w in $workers) {
    Write-Host "  PID=$($w.ProcessId) $($w.CommandLine.Substring(0, [Math]::Min(120, $w.CommandLine.Length)))..." -ForegroundColor Cyan
}

exit 0
