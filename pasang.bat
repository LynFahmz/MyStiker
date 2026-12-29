@echo off
cd /d "%~dp0"
set "PHP=php"
where php >nul 2>nul || set "PHP=C:\xampp\php\php.exe"
set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
if not exist "%MYSQL%" goto tanpaxampp
"%MYSQL%" -u root -e "select 1" >nul 2>nul || goto mati
"%MYSQL%" -u root -e "select 1 from mystiker.users limit 1" >nul 2>nul && goto siap
echo Membuat database...
"%MYSQL%" -u root < "mystiker.sql" || goto gagal
:siap
findstr /b /c:"APP_KEY=base64" .env >nul || "%PHP%" artisan key:generate --force
if not exist "public\storage" "%PHP%" artisan storage:link
"%PHP%" artisan view:clear >nul
echo.
echo MyStiker: http://127.0.0.1:8123
echo Jangan tutup jendela ini selama website dipakai.
start "" cmd /c "timeout /t 3 >nul & start http://127.0.0.1:8123"
"%PHP%" artisan serve --port=8123
pause
exit /b
:mati
echo MySQL belum jalan. Buka XAMPP, klik Start pada MySQL, lalu jalankan lagi.
pause
exit /b
:tanpaxampp
echo XAMPP tidak ditemukan di C:\xampp
pause
exit /b
:gagal
echo Gagal membuat database. Kirim tangkapan layar jendela ini.
pause
