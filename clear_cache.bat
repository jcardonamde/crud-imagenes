@echo off
echo ========================================
echo    Limpiando Cache de Laravel
echo ========================================
echo.

echo [1/3] Limpiando cache de configuración...
if exist "bootstrap\cache\config.php" del "bootstrap\cache\config.php"

echo [2/3] Limpiando cache de vistas...
if exist "storage\framework\views" rmdir /s /q "storage\framework\views"
mkdir "storage\framework\views"

echo [3/3] Limpiando cache de aplicación...
if exist "storage\framework\cache" rmdir /s /q "storage\framework\cache"
mkdir "storage\framework\cache"

echo.
echo ========================================
echo    Cache limpiado exitosamente!
echo ========================================
echo.
echo Ahora prueba accediendo a:
echo http://localhost/crud-imagenes/public
echo.
pause 