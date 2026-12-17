@echo off
cd /d "%~dp0"
"runtime\mariadb\bin\mariadb-admin.exe" --no-defaults -u root -P 3307 -h 127.0.0.1 shutdown
echo Da tat MySQL. Hay dong not cua so ChayWeb neu con mo.
timeout /t 3 >nul
