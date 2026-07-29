<#
.SYNOPSIS
    Installs the LaravelQueueWorker Windows Scheduled Task.
.DESCRIPTION
    Registers a task that runs queue-worker.ps1 via PowerShell.exe
    in a hidden window at user logon. Uses schtasks.exe for reliable
    task creation without requiring admin rights.
.PARAMETER Force
    Overwrite existing task without confirmation.
.PARAMETER DryRun
    Show what would be done without registering the task.
.EXAMPLE
    .\install-queue-worker.ps1 -Force
.NOTES
    Admin rights are NOT required for AtLogOn trigger.
    Task starts automatically at Windows logon.
#>

param(
    [switch]$Force,
    [switch]$DryRun
)

$ErrorActionPreference = 'Stop'

# ---- Resolve paths ----
$TaskName       = 'LaravelQueueWorker'
$TaskDesc       = 'Laravel queue worker for processing video jobs (videos,default)'
$ScriptDir      = $PSScriptRoot
if (-not $ScriptDir) {
    $ScriptDir = Split-Path -Parent (Get-Variable MyInvocation -Scope 0 -Value).MyCommand.Path
}
$WorkerScript   = Join-Path $ScriptDir 'queue-worker.ps1'
$ProjectRoot    = Resolve-Path (Join-Path $ScriptDir '..\..')
$PowerShellExe  = "$env:SystemRoot\System32\WindowsPowerShell\v1.0\powershell.exe"

# ---- Validate worker script ----
if (-not (Test-Path $WorkerScript)) {
    Write-Error "Worker script not found: $WorkerScript"
    exit 1
}

# ---- Validate project root ----
if (-not (Test-Path (Join-Path $ProjectRoot 'artisan'))) {
    Write-Error "Project root validation failed: artisan not found at $ProjectRoot"
    exit 1
}

# ---- Validate PowerShell executable ----
if (-not (Test-Path $PowerShellExe)) {
    Write-Error "PowerShell executable not found: $PowerShellExe"
    exit 1
}

Write-Host "=== Installer Configuration ===" -ForegroundColor Cyan
Write-Host "Task Name        : $TaskName"
Write-Host "Worker Script    : $WorkerScript" -ForegroundColor $(if (Test-Path $WorkerScript) { 'Green' } else { 'Red' })
Write-Host "Project Root     : $ProjectRoot" -ForegroundColor $(if (Test-Path (Join-Path $ProjectRoot 'artisan')) { 'Green' } else { 'Red' })
Write-Host "PowerShell Exe   : $PowerShellExe"
Write-Host ""

# ---- Remove stale task if present ----
$existing = Get-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue
if ($existing) {
    if (-not $Force -and -not $DryRun) {
        $confirm = Read-Host "Task '$TaskName' already exists. Remove and re-create? (y/N)"
        if ($confirm -ne 'y') {
            Write-Host "Aborted."
            exit 0
        }
    }
    Write-Host "Removing existing task '$TaskName'..." -ForegroundColor Yellow
    if (-not $DryRun) {
        if ($existing.State -eq 'Running') {
            Stop-ScheduledTask -TaskName $TaskName | Out-Null
            Start-Sleep -Seconds 2
        }
        schtasks /Delete /TN $TaskName /F 2>&1 | Out-Null
    }
}

# ---- Build task XML ----
$currentUser = [Environment]::UserName
$psArgs = "-NoProfile -NonInteractive -WindowStyle Hidden -ExecutionPolicy Bypass -File `"$WorkerScript`""

$xml = @"
<?xml version="1.0" encoding="UTF-16"?>
<Task version="1.2" xmlns="http://schemas.microsoft.com/windows/2004/02/mit/task">
  <RegistrationInfo>
    <Description>$TaskDesc</Description>
  </RegistrationInfo>
  <Triggers>
    <LogonTrigger>
      <Enabled>true</Enabled>
      <UserId>$currentUser</UserId>
    </LogonTrigger>
  </Triggers>
  <Principals>
    <Principal id="Author">
      <UserId>$currentUser</UserId>
      <LogonType>InteractiveToken</LogonType>
      <RunLevel>LeastPrivilege</RunLevel>
    </Principal>
  </Principals>
  <Settings>
    <Enabled>true</Enabled>
    <StartWhenAvailable>true</StartWhenAvailable>
    <MultipleInstancesPolicy>IgnoreNew</MultipleInstancesPolicy>
    <ExecutionTimeLimit>PT0S</ExecutionTimeLimit>
  </Settings>
  <Actions Context="Author">
    <Exec>
      <Command>$PowerShellExe</Command>
      <Arguments>$psArgs</Arguments>
      <WorkingDirectory>$ProjectRoot</WorkingDirectory>
    </Exec>
  </Actions>
</Task>
"@

if ($DryRun) {
    Write-Host "=== DRY RUN — No changes made ===" -ForegroundColor Yellow
    Write-Host "Would register task:" -ForegroundColor Cyan
    Write-Host "  Execute          : $PowerShellExe"
    Write-Host "  Arguments        : $psArgs"
    Write-Host "  WorkingDirectory : $ProjectRoot"
    Write-Host "  Trigger          : AtLogOn"
    Write-Host "  Principal        : $currentUser (Interactive / Limited)"
    return
}

# ---- Write XML and create task ----
$xmlPath = "$env:TEMP\laravel-queue-task.xml"
[System.IO.File]::WriteAllText($xmlPath, $xml, [System.Text.Encoding]::Unicode)

$result = schtasks /Create /TN $TaskName /XML $xmlPath /F 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Error "Failed to create task: $result"
    exit 1
}

Remove-Item -Path $xmlPath -Force -ErrorAction SilentlyContinue

# ---- Verify ----
$t = Get-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue
if (-not $t) {
    Write-Error "Task was registered but verification failed."
    exit 1
}

Write-Host ""
Write-Host "Scheduled task '$TaskName' created successfully." -ForegroundColor Green
Write-Host "Trigger   : AtLogOn for user '$currentUser'" -ForegroundColor Cyan
Write-Host "Execute   : $PowerShellExe"
Write-Host "Arguments : $psArgs"
Write-Host "Worker    : $WorkerScript"
Write-Host ""
Write-Host "To start now (without logging out):" -ForegroundColor Yellow
Write-Host "  Start-ScheduledTask -TaskName '$TaskName'" -ForegroundColor Yellow
Write-Host ""
Write-Host "To verify status:" -ForegroundColor Yellow
Write-Host "  .\scripts\queue-worker\status-queue-worker.ps1" -ForegroundColor Yellow
