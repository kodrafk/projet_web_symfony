@echo off
chcp 65001 >nul
cd /d "%~dp0"
if not exist "public\css" mkdir "public\css"
copy /Y "styles.css" "public\css\styles.css"
if %errorlevel% equ 0 (
    echo OK: styles.css copie vers public\css\
) else (
    echo ERREUR: Echec de la copie
)
pause
