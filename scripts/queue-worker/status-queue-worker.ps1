<#
.SYNOPSIS
    Shows comprehensive status of the LaravelQueueWorker.
.DESCRIPTION
    Displays task state, paths, worker processes, queue stats, and log tail.
#>

$ErrorActionPreference = 'Stop'
$TaskName = 'LaravelQueueWorker'

try {
    $task = Get-ScheduledTask -TaskName $TaskName -ErrorAction Stop
} catch {
    Write-Host "Task '$TaskName' not found. Run install-queue-worker.ps1 first." -ForegroundColor Red
    exit 1
}

Write-Host "=== Scheduled Task Status ===" -ForegroundColor Cyan
Write-Host "Task Name    : $TaskName"
Write-Host "Task Path    : $($task.TaskPath)"
Write-Host "State        : $($task.State)" -ForegroundColor $(if ($task.State -eq 'Running') { 'Green' } else { 'Yellow' })
Write-Host "Enabled      : $($task.Enabled)"
try {
    $info = Get-ScheduledTaskInfo -TaskName $TaskName -ErrorAction SilentlyContinue
    Write-Host "Last Run     : $(if ($info.LastRunTime -eq [datetime]::MinValue) { 'Never' } else { $info.LastRunTime })"
    Write-Host "Last Result  : $($info.LastTaskResult) $(if ($info.LastTaskResult -eq 0) { '(OK)' } else { '(Error)' })"
    Write-Host "Next Run     : $(if ($info.NextRunTime -eq [datetime]::MaxValue) { 'N/A' } else { $info.NextRunTime })"
} catch {
    Write-Host "Task info    : unavailable" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "=== Action Paths ===" -ForegroundColor Cyan
foreach ($action in $task.Actions) {
    $exeExists  = Test-Path $action.Execute
    $wdExists   = Test-Path $action.WorkingDirectory
    Write-Host "Execute          : $($action.Execute)" -ForegroundColor $(if ($exeExists) { 'Green' } else { 'Red' })
    Write-Host "Arguments        : $($action.Arguments)"
    Write-Host "WorkingDirectory : $($action.WorkingDirectory)" -ForegroundColor $(if ($wdExists) { 'Green' } else { 'Red' })
}

Write-Host ""
Write-Host "=== PHP Binary ===" -ForegroundColor Cyan
$phpBin = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $phpBin) { $phpBin = 'D:\Xampp\php\php.exe' }
Write-Host "PHP binary : $phpBin" -ForegroundColor $(if (Test-Path $phpBin) { 'Green' } else { 'Red' })
Write-Host "PHP version: $(php -v 2>&1 | Select-Object -First 1)"

Write-Host ""
Write-Host "=== Worker Processes ===" -ForegroundColor Cyan
$workers = Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" | Where-Object {
    $_.CommandLine -like '*artisan*queue:work*'
}
$workerCount = @($workers).Count
if ($workerCount -eq 0) {
    Write-Host "No worker processes found." -ForegroundColor Red
} else {
    Write-Host "Worker processes: $workerCount" -ForegroundColor Green
    foreach ($w in $workers) {
        Write-Host "  PID=$($w.ProcessId) $($w.CommandLine)" -ForegroundColor Cyan
    }
}

Write-Host ""
Write-Host "=== Project Root ===" -ForegroundColor Cyan
$projectRoot = Resolve-Path (Join-Path $PSScriptRoot '..\..')
Write-Host "Project root: $projectRoot"
$artisanExists = Test-Path (Join-Path $projectRoot 'artisan')
Write-Host "artisan     : $(if ($artisanExists) { 'found' } else { 'MISSING' })" -ForegroundColor $(if ($artisanExists) { 'Green' } else { 'Red' })

Write-Host ""
Write-Host "=== Queue Health ===" -ForegroundColor Cyan
try {
    php (Join-Path $projectRoot 'artisan') queue:health 2>&1 | ForEach-Object { Write-Host "  $_" }
} catch {
    Write-Host "  queue:health unavailable" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "=== Worker Log (last 10 lines) ===" -ForegroundColor Cyan
$logFile = Join-Path $projectRoot 'storage\logs\queue-worker-windows.log'
if (Test-Path $logFile) {
    Get-Content -Path $logFile -Tail 10 | ForEach-Object { Write-Host "  $_" }
} else {
    Write-Host "  No log file yet." -ForegroundColor Yellow
}
