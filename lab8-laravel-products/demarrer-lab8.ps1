$ErrorActionPreference = 'Stop'
$php = Join-Path $env:LOCALAPPDATA 'Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe'
$base = 'C:\Users\monsi\Documents\Labs\mysql-labs-local'
. (Join-Path $base 'lire-secret.ps1')
$env:DB_CONNECTION = 'mysql'
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '33316'
$env:DB_DATABASE = 'lab8'
$env:DB_USERNAME = 'lab_app'
$env:DB_PASSWORD = Read-LabSecret 'mysql-app.secret'
Set-Location $PSScriptRoot
& $php artisan serve --host=127.0.0.1 --port=8000
