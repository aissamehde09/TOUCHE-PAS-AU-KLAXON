$ErrorActionPreference = 'Stop'

$php = (Get-Command php -ErrorAction Stop).Source
$extensionDirectory = Join-Path (Split-Path $php -Parent) 'ext'
$pdoMysql = Join-Path $extensionDirectory 'php_pdo_mysql.dll'
$mbstring = Join-Path $extensionDirectory 'php_mbstring.dll'

if (-not (Test-Path -LiteralPath $pdoMysql)) {
    throw "Extension PDO MySQL introuvable : $pdoMysql"
}

if (-not (Test-Path -LiteralPath $mbstring)) {
    throw "Extension mbstring introuvable : $mbstring"
}

Write-Host 'Touche Pas Au Klaxon : http://localhost:8000' -ForegroundColor Cyan
Write-Host 'Arrêt du serveur : Ctrl+C' -ForegroundColor DarkGray

& $php `
    -d "extension_dir=$extensionDirectory" `
    -d 'extension=pdo_mysql' `
    -d 'extension=mbstring' `
    -S 'localhost:8000' `
    -t 'public'
