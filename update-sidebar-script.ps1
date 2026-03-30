# Script untuk update sidebar di semua file admin
# BACKUP dulu sebelum menjalankan script ini!

$files = @(
    "resources/views/Admin/Buku/index.blade.php",
    "resources/views/Admin/Buku/create.blade.php",
    "resources/views/Admin/Buku/edit.blade.php",
    "resources/views/Admin/Buku/show.blade.php",
    "resources/views/Admin/Kategori/index.blade.php",
    "resources/views/Admin/Kategori/create.blade.php",
    "resources/views/Admin/Kategori/edit.blade.php",
    "resources/views/Admin/Petugas/index.blade.php",
    "resources/views/Admin/Petugas/create.blade.php",
    "resources/views/Admin/Petugas/edit.blade.php",
    "resources/views/Admin/User/index.blade.php",
    "resources/views/Admin/User/create.blade.php",
    "resources/views/Admin/User/edit.blade.php",
    "resources/views/Admin/Peminjaman/index.blade.php",
    "resources/views/Admin/Pengembalian/index.blade.php",
    "resources/views/Admin/Laporan/index.blade.php",
    "resources/views/Admin/Profil/index.blade.php"
)

$sidebarInclude = "        @include('Admin.Layouts.sidebar')"
$stylesInclude = "    @include('Admin.Layouts.styles')"

foreach ($file in $files) {
    if (Test-Path $file) {
        Write-Host "Processing: $file"
        
        $content = Get-Content $file -Raw
        
        # Cari dan replace sidebar lama dengan include
        # Pattern: dari <!-- SIDEBAR --> sampai </aside>
        $pattern = '(?s)<!-- SIDEBAR -->.*?</aside>'
        $content = $content -replace $pattern, $sidebarInclude
        
        # Cari dan replace style lama dengan include
        # Pattern: dari <style> yang berisi .sidebar-collapsed sampai </style>
        $stylePattern = '(?s)<style>.*?\.sidebar-collapsed.*?</style>'
        $content = $content -replace $stylePattern, $stylesInclude
        
        # Simpan file
        Set-Content $file -Value $content -NoNewline
        
        Write-Host "Updated: $file" -ForegroundColor Green
    } else {
        Write-Host "Not found: $file" -ForegroundColor Red
    }
}

Write-Host "`nDone! All files updated." -ForegroundColor Cyan
