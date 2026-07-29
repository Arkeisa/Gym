<#
.SYNOPSIS
    Supervised Laravel queue worker for Windows Scheduled Task.
.DESCRIPTION
    Resolves the project root, PHP binary, then runs a supervision loop
    that launches php artisan queue:work and restarts it on exit.
    Designed to be executed by a Scheduled Task with -WindowStyle Hidden.
.NOTES
    Do not run this script directly in a visible terminal.
    Use install-queue-worker.ps1 to register it as a Scheduled Task.
#>

$ErrorActionPreference = 'Stop'
$LogFile  = $null
$PhpBinary = $null
$ProjectRoot = $null

function Write-Log {
    param([string]$Message)
    $timestamp = Get-Date -Format 'yyyy-MM-dd HH:mm:ss'
    $line = "$timestamp $Message"
    if ($LogFile) {
        Add-Content -Path $LogFile -Value $line
    }
    Write-Host $line
}

# ---- 1. Resolve project root (parent of scripts\queue-worker) ----
$ScriptDir = $PSScriptRoot
if (-not $ScriptDir) {
    $ScriptDir = Split-Path -Parent (Get-Variable MyInvocation -Scope 0 -Value).MyCommand.Path
}
$ProjectRoot = Resolve-Path (Join-Path $ScriptDir '..\..')
$LogFile = Join-Path $ProjectRoot 'storage\logs\queue-worker-windows.log'

Write-Log "=== Worker wrapper starting ==="
Write-Log "ScriptDir  : $ScriptDir"
Write-Log "ProjectRoot: $ProjectRoot"

# ---- 2. Verify project root has artisan ----
$ArtisanPath = Join-Path $ProjectRoot 'artisan'
if (-not (Test-Path $ArtisanPath)) {
    Write-Log "FATAL: artisan not found at $ArtisanPath"
    exit 1
}

# ---- 3. Resolve PHP binary ----
$PhpBinary = $env:PHP_BINARY_PATH
if (-not $PhpBinary) {
    $fromWhich = (Get-Command php -ErrorAction SilentlyContinue).Source
    if ($fromWhich) { $PhpBinary = $fromWhich }
}
if (-not $PhpBinary) {
    $candidates = @(
        'D:\Xampp\php\php.exe',
        'C:\xampp\php\php.exe',
        'C:\php\php.exe'
    )
    $PhpBinary = $candidates | Where-Object { Test-Path $_ } | Select-Object -First 1
}
if (-not $PhpBinary -or -not (Test-Path $PhpBinary)) {
    Write-Log "FATAL: PHP binary not found. Set PHP_BINARY_PATH env var or install PHP."
    exit 1
}
Write-Log "PHP binary : $PhpBinary"

# ---- 4. Worker command ----
$WorkerArgs = @(
    'artisan', 'queue:work', 'database',
    '--queue=videos,default',
    '--sleep=3',
    '--tries=3',
    '--timeout=3600',
    '--memory=512',
    '-v'
)
$WorkerCommand = "& ""$PhpBinary"" $($WorkerArgs -join ' ')"
Write-Log "Worker cmd : $WorkerCommand"

# ---- 5. Supervision loop ----
Set-Location -LiteralPath $ProjectRoot

while ($true) {
    Write-Log "--- Starting queue worker ---"

    try {
        $proc = Start-Process -FilePath $PhpBinary -ArgumentList $WorkerArgs -NoNewWindow -Wait -PassThru
        $exitCode = $proc.ExitCode
        Write-Log "Worker exited with code $exitCode"
    } catch {
        Write-Log "Worker launch failed: $_"
        $exitCode = -1
    }

    # Exit code 0 means queue:restart was issued or worker naturally completed
    # Exit code 1 means error
    # The loop restarts in all cases; Scheduled Task stops this process to kill the loop

    Write-Log "Restarting worker in 5 seconds..."
    Start-Sleep -Seconds 5
}
