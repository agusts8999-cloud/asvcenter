@echo off
setlocal EnableDelayedExpansion
cd /d "%~dp0"

set "PHP="
REM Naik dari www\asvcenter ke folder laragon\ bin\php\<versi>\php.exe
for /d %%D in ("..\..\bin\php\*") do (
  if exist "%%~fD\php.exe" (
    set "PHP=%%~fD\php.exe"
    goto :havephp
  )
)
:havephp
if "%PHP%"=="" if exist "C:\laragon\bin\php\php-8.3.29-nts-Win32-vs16-x64\php.exe" set "PHP=C:\laragon\bin\php\php-8.3.29-nts-Win32-vs16-x64\php.exe"

where php >nul 2>nul
if "%PHP%"=="" set "PHP=php"

echo yes | "%PHP%" artisan migrate --seed --force %*
set ERR=!ERRORLEVEL!
if !ERR! neq 0 (
  echo.
  echo Gagal. Pastikan PATH berisi php.exe Laragon, atau jalankan dari CMD di folder ini setelah mengedit migrate.bat.
  exit /b !ERR!
)
