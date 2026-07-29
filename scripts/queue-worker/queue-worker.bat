@echo off
REM queue-worker.bat — Compatibility wrapper that calls queue-worker.ps1
REM This file is preserved for legacy compatibility.
REM The Scheduled Task now executes queue-worker.ps1 directly via PowerShell.

setlocal enabledelayedexpansion

REM Resolve the PowerShell script path (same directory as this batch file)
set "SCRIPT_DIR=%~dp0"
set "PS_SCRIPT=%SCRIPT_DIR%queue-worker.ps1"

REM Launch the PowerShell wrapper with hidden window
PowerShell.exe -NoProfile -NonInteractive -WindowStyle Hidden -ExecutionPolicy Bypass -File "%PS_SCRIPT%"

exit /b %ERRORLEVEL%
