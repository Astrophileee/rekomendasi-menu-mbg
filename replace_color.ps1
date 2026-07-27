$files = Get-ChildItem -Path C:\laragon\www\app-MBG\resources\views -Recurse -Filter *.blade.php
foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    if ($content -match 'green-') {
        $modified = $content -replace 'green-', 'primary-'
        Set-Content -Path $file.FullName -Value $modified
        Write-Host "Modified: $($file.FullName)"
    }
}
Write-Host "Done."
