# Script pour copier les assets (contourne les problemes d'encodage)
# Executer depuis le dossier du projet : .\copy-assets.ps1
$projectRoot = if ($PSScriptRoot) { $PSScriptRoot } else { Get-Location }
$cssDir = Join-Path $projectRoot "public\css"
if (-not (Test-Path $cssDir)) { New-Item -ItemType Directory -Force -Path $cssDir | Out-Null }
$src = Join-Path $projectRoot "styles.css"
$dest = Join-Path $cssDir "styles.css"
if (Test-Path $src) {
    Copy-Item -Path $src -Destination $dest -Force
    Write-Host "OK: styles.css copie vers public\css\styles.css"
} else {
    Write-Host "ERREUR: styles.css introuvable dans $projectRoot"
}
