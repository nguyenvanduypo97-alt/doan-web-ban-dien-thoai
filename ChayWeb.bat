@echo off
chcp 65001 >nul
title PhoneStore Omnichannel
cd /d "%~dp0"
if not exist "data\mysql\mysql" (
  echo [1/4] Khoi tao co so du lieu lan dau...
  if not exist data mkdir data
  "runtime\mariadb\bin\mariadb-install-db.exe" --datadir="%~dp0data\mysql" >nul
)
echo [2/4] Bat may chu MySQL cong 3307...
start "PhoneStore MySQL" /min "runtime\mariadb\bin\mariadbd.exe" --no-defaults --datadir="%~dp0data\mysql" --port=3307 --bind-address=127.0.0.1 --character-set-server=utf8mb4
echo [3/4] Kiem tra du lieu...
"runtime\php\php.exe" -c runtime\php\php.ini database\setup.php
if errorlevel 1 ( echo Khong ket noi duoc MySQL. & pause & exit /b 1 )
echo [4/4] Mo web tai http://localhost:8080
start "" http://localhost:8080
echo.
echo De TAT web: bam Ctrl+C hoac dong cua so nay, roi chay TatWeb.bat
"runtime\php\php.exe" -c runtime\php\php.ini -S localhost:8080 router.php
