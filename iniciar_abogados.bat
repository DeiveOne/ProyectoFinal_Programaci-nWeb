@echo off
setlocal
title Iniciar Gabinete Juridico

set "PROJECT_DIR=%~dp0"
set "PHP_EXE=E:\XAMPP\php\php.exe"
set "PHP_EXT_DIR=E:\XAMPP\php\ext"
set "MYSQL_EXE=E:\XAMPP\mysql\bin\mysql.exe"

rem Ajusta estas variables si tu base local usa otros datos.
set "DB_HOST=127.0.0.1"
set "DB_NAME=db_abogados"
set "DB_USER=root"
set "DB_PASSWORD="
set "MYSQL_PASSWORD_ARG="
if defined DB_PASSWORD set "MYSQL_PASSWORD_ARG=--password=%DB_PASSWORD%"

set "APP_URL=http://127.0.0.1:8000/index.php?route=login"
set "PHP_INI=%TEMP%\abogados_php_local.ini"

if not exist "%PHP_EXE%" (
    echo No se encontro PHP de XAMPP:
    echo %PHP_EXE%
    echo Edita PHP_EXE en este archivo para indicar la ubicacion correcta.
    pause
    exit /b 1
)

if not exist "%PHP_EXT_DIR%\php_pdo_mysql.dll" (
    echo No se encontro la extension PDO MySQL:
    echo %PHP_EXT_DIR%\php_pdo_mysql.dll
    pause
    exit /b 1
)

if not exist "%MYSQL_EXE%" (
    echo No se encontro el cliente MySQL de XAMPP:
    echo %MYSQL_EXE%
    pause
    exit /b 1
)

"%MYSQL_EXE%" --protocol=TCP --host=%DB_HOST% --port=3306 --user=%DB_USER% %MYSQL_PASSWORD_ARG% --connect-timeout=3 --batch --skip-column-names -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='%DB_NAME%' AND table_name IN ('usuario','cliente','asunto','asunto_procurador')" >"%TEMP%\abogados_table_count.txt" 2>nul
if errorlevel 1 (
    echo No pude comprobar la base %DB_NAME% o faltan sus tablas.
    echo Inicia MySQL en XAMPP y crea/importa el esquema db_abogados antes de iniciar.
    echo Revisa la seccion de inicio local en README.md.
    del "%TEMP%\abogados_table_count.txt" >nul 2>&1
    pause
    exit /b 1
)
set /p "TABLE_COUNT=" <"%TEMP%\abogados_table_count.txt"
del "%TEMP%\abogados_table_count.txt" >nul 2>&1
if not "%TABLE_COUNT%"=="4" (
    echo La base %DB_NAME% no tiene las cuatro tablas esperadas.
    echo Importa database\schema.sql solo si necesitas crear las tablas desde cero.
    pause
    exit /b 1
)

>"%PHP_INI%" echo extension_dir="%PHP_EXT_DIR%"
>>"%PHP_INI%" echo extension=php_pdo_mysql.dll
>>"%PHP_INI%" echo session.save_path="%TEMP%"
>>"%PHP_INI%" echo date.timezone=America/Bogota

"%MYSQL_EXE%" --protocol=TCP --host=%DB_HOST% --port=3306 --user=%DB_USER% %MYSQL_PASSWORD_ARG% --connect-timeout=3 --database=%DB_NAME% --batch --skip-column-names -e "SELECT COUNT(*) FROM usuario WHERE rol='Admin'" >"%TEMP%\abogados_admin_count.txt" 2>nul
if errorlevel 1 (
    echo No pude revisar las cuentas Admin de %DB_NAME%.
    del "%TEMP%\abogados_admin_count.txt" >nul 2>&1
    pause
    exit /b 1
)
set /p "ADMIN_COUNT=" <"%TEMP%\abogados_admin_count.txt"
del "%TEMP%\abogados_admin_count.txt" >nul 2>&1
if "%ADMIN_COUNT%"=="0" (
    echo No existe un Admin inicial. Vamos a crear uno ahora.
    "%PHP_EXE%" -c "%PHP_INI%" "%PROJECT_DIR%database\create_admin.php"
    if errorlevel 1 (
        echo No se pudo crear la cuenta Admin. Revisa los datos y vuelve a iniciar.
        pause
        exit /b 1
    )
)

echo Iniciando Gabinete Juridico con la base %DB_NAME%...
start "Gabinete Juridico - Servidor local" /D "%PROJECT_DIR%" "%PHP_EXE%" -c "%PHP_INI%" -S 127.0.0.1:8000 -t "%PROJECT_DIR%public"
timeout /t 2 /nobreak >nul
start "" "%APP_URL%"
echo.
echo La aplicacion se abrio en el navegador.
echo Para detener el servidor, cierra la ventana "Gabinete Juridico - Servidor local".
echo.
pause
endlocal
