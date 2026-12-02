<#
Paket deploy TAHAP 14 (local -> ..\flobiz-deploy).
Jalankan dari root proyek:
powershell -ExecutionPolicy Bypass -File .\buat-paket-deploy.ps1
#>
$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$destRoot = Join-Path (Split-Path $root -Parent) 'flobiz-deploy'
$destHtdocs = Join-Path $destRoot 'htdocs'
$sqlOut = Join-Path $destRoot 'flobiz-export.sql'

Write-Host "Root: $root"
Write-Host "Dest: $destHtdocs"
Write-Host "SQL : $sqlOut"

if (Test-Path -LiteralPath $destRoot) {
    Remove-Item -Recurse -Force -LiteralPath $destRoot
}
New-Item -ItemType Directory -Force -Path $destHtdocs | Out-Null

$only = @('application', 'assets', 'system', 'uploads', 'index.php', '.htaccess')
foreach ($name in $only) {
    $src = Join-Path $root $name
    if (-not (Test-Path -LiteralPath $src)) { throw "Missing required path: $src" }
    Copy-Item -Recurse -Force -LiteralPath $src -Destination (Join-Path $destHtdocs $name)
}

function Clear-DirKeepIndex([string]$dir) {
    if (-not (Test-Path -LiteralPath $dir)) {
        New-Item -ItemType Directory -Force -Path $dir | Out-Null
    }
    Get-ChildItem -Force -LiteralPath $dir | Where-Object { $_.Name -ne 'index.html' } | ForEach-Object {
        Remove-Item -Recurse -Force -LiteralPath $_.FullName
    }
    if (-not (Test-Path -LiteralPath (Join-Path $dir 'index.html'))) {
        $rel = $dir.Substring($destHtdocs.Length + 1)
        $srcCandidate = Join-Path $root $rel 'index.html'
        if (Test-Path -LiteralPath $srcCandidate) {
            Copy-Item -LiteralPath $srcCandidate -Destination (Join-Path $dir 'index.html') -Force
        }
    }
}

$logsDir = Join-Path $destHtdocs 'application\logs'
$cacheDir = Join-Path $destHtdocs 'application\cache'
$sessDir = Join-Path $destHtdocs 'application\cache\sessions'
Clear-DirKeepIndex $logsDir
Clear-DirKeepIndex $cacheDir
New-Item -ItemType Directory -Force -Path $sessDir | Out-Null
Get-ChildItem -Force -LiteralPath $sessDir | Where-Object { $_.Name -ne 'index.html' } | ForEach-Object {
    Remove-Item -Recurse -Force -LiteralPath $_.FullName
}
if (-not (Test-Path -LiteralPath (Join-Path $sessDir 'index.html'))) {
    $srcSessIndex = Join-Path $root 'application\cache\sessions\index.html'
    if (Test-Path -LiteralPath $srcSessIndex) {
        Copy-Item -LiteralPath $srcSessIndex -Destination (Join-Path $sessDir 'index.html') -Force
    }
}

Remove-Item -Force -ErrorAction SilentlyContinue -LiteralPath (Join-Path $destHtdocs 'application\config\secrets.php')
Remove-Item -Force -ErrorAction SilentlyContinue -LiteralPath (Join-Path $destHtdocs 'application\config\database.local.php')
Get-ChildItem -Recurse -File -LiteralPath $destHtdocs -Filter '*.example.php' | ForEach-Object {
    Remove-Item -Force -LiteralPath $_.FullName
}

$bytes = New-Object byte[] 32
[System.Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($bytes)
$hex = -join ($bytes | ForEach-Object { $_.ToString('x2') })
$secretsPhp = "<?php`r`n" +
    "defined('BASEPATH') OR exit('No direct script access allowed');`r`n`r`n" +
    "`$config['encryption_key'] = '$hex';`r`n"
[System.IO.File]::WriteAllText((Join-Path $destHtdocs 'application\config\secrets.php'), $secretsPhp, [System.Text.UTF8Encoding]::new($false))

Copy-Item -LiteralPath (Join-Path $root 'application\config\database.local.example.php') `
    -Destination (Join-Path $destHtdocs 'application\config\database.local.php') -Force

$dbPhp = Get-Content -Raw -LiteralPath (Join-Path $root 'application\config\database.php')
function Get-DbValue([string]$key) {
    $match = [regex]::Match($dbPhp, "['`"]$key['`"]\s*=>\s*'([^']*)'")
    if (-not $match.Success) { throw "Nilai database '$key' tidak ditemukan." }
    return $match.Groups[1].Value
}
$dbHost = Get-DbValue 'hostname'
$dbUser = Get-DbValue 'username'
$dbPass = Get-DbValue 'password'
$dbName = Get-DbValue 'database'

$mypath = Get-ChildItem -Path 'C:\laragon\bin\mysql' -Directory -ErrorAction SilentlyContinue |
    ForEach-Object { Join-Path $_.FullName 'bin\mysqldump.exe' } |
    Where-Object { Test-Path -LiteralPath $_ } |
    Select-Object -First 1

if (-not $mypath) {
    Write-Warning "mysqldump.exe tidak ditemukan. Ekspor manual lewat phpMyAdmin lalu simpan sebagai $sqlOut"
    $guide = @"
Ekspor database lewat phpMyAdmin:
1. Buka phpMyAdmin Laragon, pilih database $dbName.
2. Klik tab Export, pilih Quick, format SQL.
3. Centang "Add DROP TABLE / VIEW / PROCEDURE / FUNCTION" bila perlu.
4. Klik Go, simpan hasilnya sebagai flobiz-export.sql di folder flobiz-deploy.
5. Pastikan file SQL tidak berisi CREATE DATABASE atau USE.
"@
    [System.IO.File]::WriteAllText((Join-Path $destRoot 'PETUNJUK_EKSPOR.md'), $guide, [System.Text.UTF8Encoding]::new($false))
} else {
    Write-Host "mysqldump ditemukan."
    $dumpArgs = @(
        '--no-create-db',
        '--default-character-set=utf8mb4',
        '--no-tablespaces',
        '--skip-comments',
        "--host=$dbHost",
        "--user=$dbUser",
        $dbName
    )
    $oldPwd = $env:MYSQL_PWD
    $oldEap = $ErrorActionPreference
    $env:MYSQL_PWD = $dbPass
    $ErrorActionPreference = 'Continue'
    try {
        $dumpText = (& $mypath @dumpArgs 2>&1 | Out-String)
        $dumpExit = $LASTEXITCODE
    } finally {
        $ErrorActionPreference = $oldEap
        if ($null -eq $oldPwd) { Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue } else { $env:MYSQL_PWD = $oldPwd }
    }
    if ($dumpExit -ne 0 -or [string]::IsNullOrWhiteSpace($dumpText)) {
        Write-Warning "Ekspor mysqldump gagal. Gunakan phpMyAdmin sesuai PETUNJUK_EKSPOR.md."
        $guide = @"
Ekspor database lewat phpMyAdmin:
1. Buka phpMyAdmin Laragon, pilih database $dbName.
2. Klik tab Export, pilih Quick, format SQL.
3. Klik Go, simpan hasilnya sebagai flobiz-export.sql di folder flobiz-deploy.
4. Pastikan file SQL tidak berisi CREATE DATABASE atau USE.
"@
        [System.IO.File]::WriteAllText((Join-Path $destRoot 'PETUNJUK_EKSPOR.md'), $guide, [System.Text.UTF8Encoding]::new($false))
    } else {
        $dumpText = [regex]::Replace($dumpText, '(?im)^CREATE DATABASE[^\r\n]*;\s*\r?\n?', '')
        $dumpText = [regex]::Replace($dumpText, '(?im)^USE\s+[^;\r\n]+;\s*\r?\n?', '')
        [System.IO.File]::WriteAllText($sqlOut, $dumpText, [System.Text.UTF8Encoding]::new($false))
        Write-Host "SQL diekspor: flobiz-export.sql"
    }
}

Write-Host ''
Write-Host '== RINGKASAN PAKET =='
$files = Get-ChildItem -Recurse -File -LiteralPath $destHtdocs
Write-Host "Jumlah berkas: $($files.Count)"
$totalBytes = ($files | Measure-Object Length -Sum).Sum
Write-Host ("Total ukuran: {0:N2} MB" -f ($totalBytes / 1MB))
Write-Host ("Jumlah berkas < 30000: {0}" -f ($files.Count -lt 30000))

foreach ($ext in @('.php', '.js', '.css', '.html')) {
    $f = $files | Where-Object { $_.Extension -eq $ext } | Sort-Object Length -Descending | Select-Object -First 1
    if ($f) {
        $rel = $f.FullName.Substring($destHtdocs.Length + 1)
        Write-Host ("Terbesar {0,-5}: {1} ({2:N2} KB, <1MB: {3})" -f $ext, $rel, ($f.Length / 1KB), ($f.Length -lt 1MB))
    }
}

$ht = Get-Item -LiteralPath (Join-Path $destHtdocs '.htaccess')
Write-Host (".htaccess: {0} bytes (<10 KB: {1})" -f $ht.Length, ($ht.Length -lt 10KB))

$forbidden = $files | Where-Object {
    $rel = $_.FullName.Substring($destHtdocs.Length + 1)
    $rel -in @('AGENTS.md', 'DEPLOY.md', 'README.md') -or
    $rel -match '^database[\\/]' -or
    $rel -match '(^|[\\/])opencode[^\\/]*$' -or
    $rel -match '^cek[^\\/]*$' -or
    $rel -match '^[^\\/]+\.ps1$' -or
    $rel -match '\.example\.php$' -or
    $rel -match '\.log$'
}
Write-Host "Berkas terlarang: $($forbidden.Count)"
foreach ($f in $forbidden) { Write-Host "  !! $($f.FullName.Substring($destHtdocs.Length + 1))" }

if (Test-Path -LiteralPath $sqlOut) {
    Write-Host ("flobiz-export.sql: {0:N2} MB" -f ((Get-Item -LiteralPath $sqlOut).Length / 1MB))
} else {
    Write-Host 'flobiz-export.sql: TIDAK ADA'
}
