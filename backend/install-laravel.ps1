# ZCRM API - Laravel Installation Script
# Run as Administrator in PowerShell

Write-Host "=== ZCRM API Setup ===" -ForegroundColor Cyan

# Check if PHP is installed
$phpVersion = php --version 2>$null
if (-not $phpVersion) {
    Write-Host "PHP not found. Installing via Scoop..." -ForegroundColor Yellow
    
    # Install Scoop if not present
    if (-not (Get-Command scoop -ErrorAction SilentlyContinue)) {
        Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser -Force
        Invoke-RestMethod -Uri https://get.scoop.sh | Invoke-Expression
    }
    
    scoop install php composer
} else {
    Write-Host "PHP found: $phpVersion" -ForegroundColor Green
}

# Check Composer
$composerVersion = composer --version 2>$null
if (-not $composerVersion) {
    Write-Host "Composer not found. Installing..." -ForegroundColor Yellow
    if (Get-Command scoop -ErrorAction SilentlyContinue) {
        scoop install composer
    } else {
        Write-Host "Please install Composer manually from https://getcomposer.org/download/" -ForegroundColor Red
        exit 1
    }
}

# Navigate to project
$projectPath = "C:\Users\pc\Documents\zcrm-api"
if (-not (Test-Path $projectPath)) {
    Write-Host "Project directory not found: $projectPath" -ForegroundColor Red
    exit 1
}

Set-Location $projectPath
Write-Host "Working in: $projectPath" -ForegroundColor Green

# Install dependencies
Write-Host "Installing Composer dependencies..." -ForegroundColor Cyan
composer install --no-interaction --prefer-dist

# Setup .env
if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host ".env file created from .env.example" -ForegroundColor Green
}

# Generate app key
php artisan key:generate

Write-Host ""
Write-Host "=== Next Steps ===" -ForegroundColor Cyan
Write-Host "1. Edit .env and set your MySQL credentials:" -ForegroundColor Yellow
Write-Host "   DB_DATABASE=zcrm" -ForegroundColor White
Write-Host "   DB_USERNAME=root" -ForegroundColor White
Write-Host "   DB_PASSWORD=your_password" -ForegroundColor White
Write-Host ""
Write-Host "2. Create the database:" -ForegroundColor Yellow
Write-Host "   CREATE DATABASE zcrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" -ForegroundColor White
Write-Host ""
Write-Host "3. Run migrations and seed:" -ForegroundColor Yellow
Write-Host "   php artisan migrate" -ForegroundColor White
Write-Host "   php artisan db:seed" -ForegroundColor White
Write-Host "   php artisan storage:link" -ForegroundColor White
Write-Host ""
Write-Host "4. Start the server:" -ForegroundColor Yellow
Write-Host "   php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "Default admin: admin@zcrm.local / Admin@12345" -ForegroundColor Green
