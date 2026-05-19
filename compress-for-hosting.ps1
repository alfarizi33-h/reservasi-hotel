# Script untuk compress project Laravel untuk hosting
# Jalankan di root project: powershell -ExecutionPolicy Bypass -File compress-for-hosting.ps1

$projectName = "pjk2"
$excludeFolders = @("vendor", "node_modules", "storage\logs", "storage\framework\cache", "storage\framework\sessions", "storage\framework\views", "tests", ".git")
$excludeFiles = @(".env", ".gitignore", ".gitattributes", "compress-for-hosting.ps1")

$zipPath = "$PSScriptRoot\${projectName}-hosting.zip"

# Hapus zip lama jika ada
if (Test-Path $zipPath) {
    Remove-Item $zipPath -Force
    Write-Host "Menghapus zip lama..." -ForegroundColor Yellow
}

Write-Host "Membuat archive untuk hosting..." -ForegroundColor Green

# Build assets dulu
Write-Host "Building assets..." -ForegroundColor Cyan
npm run build 2>&1 | Out-Null

# Buat zip dengan exclude
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, 'Create')

Get-ChildItem -Path $PSScriptRoot -Recurse -Force | ForEach-Object {
    $relativePath = $_.FullName.Substring($PSScriptRoot.Length + 1)
    
    # Skip folder yang diexclude
    $skip = $false
    foreach ($exclude in $excludeFolders) {
        if ($relativePath -like "$exclude*" -or $relativePath -like "$exclude\*") {
            $skip = $true
            break
        }
    }
    
    # Skip file yang diexclude
    foreach ($excludeFile in $excludeFiles) {
        if ($_.Name -eq $excludeFile) {
            $skip = $true
            break
        }
    }
    
    # Skip folder kosong
    if ($_.PSIsContainer) {
        return
    }
    
    if (-not $skip) {
        try {
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $relativePath)
        } catch {
            Write-Host "Warning: Gagal menambahkan $relativePath" -ForegroundColor Yellow
        }
    }
}

$zip.Dispose()

Write-Host "`n========================================" -ForegroundColor Green
Write-Host "Archive berhasil dibuat!" -ForegroundColor Green
Write-Host "File: $zipPath" -ForegroundColor Cyan
Write-Host "Ukuran: $([math]::Round((Get-Item $zipPath).Length / 1MB, 2)) MB" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Green
Write-Host "`nInstruksi upload ke hosting:" -ForegroundColor Yellow
Write-Host "1. Upload file ZIP ke hosting" -ForegroundColor White
Write-Host "2. Extract di folder public_html atau root" -ForegroundColor White
Write-Host "3. Jalankan: composer install --no-dev --optimize-autoloader" -ForegroundColor White
Write-Host "4. Jalankan: cp .env.example .env" -ForegroundColor White
Write-Host "5. Jalankan: php artisan key:generate" -ForegroundColor White
Write-Host "6. Jalankan: php artisan migrate --force" -ForegroundColor White
Write-Host "7. Jalankan: php artisan storage:link" -ForegroundColor White
Write-Host "8. Set folder permission: storage & bootstrap/cache (755)" -ForegroundColor White
