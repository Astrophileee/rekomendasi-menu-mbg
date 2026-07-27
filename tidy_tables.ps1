$files = Get-ChildItem -Path C:\laragon\www\app-MBG\resources\views -Recurse -Filter *.blade.php
foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $modified = $content

    # Tidy table headers
    $modified = $modified -replace '<tr class="bg-primary-600 text-white">', '<tr class="bg-slate-50 text-slate-700 border-b border-slate-200">'
    $modified = $modified -replace '<tr class="bg-primary-600 text-white text-xs">', '<tr class="bg-slate-50 text-slate-700 text-xs border-b border-slate-200">'
    
    # Remove the heavy top border
    $modified = $modified -replace '<div class="h-1.5 w-full bg-primary-600"></div>', ''
    
    # Softer hover effect for rows
    $modified = $modified -replace 'hover:bg-primary-50/50', 'hover:bg-slate-50'
    $modified = $modified -replace 'hover:bg-primary-50/40', 'hover:bg-slate-50'

    # Action buttons: Make them softer or outline style
    $modified = $modified -replace 'bg-red-600 text-white', 'bg-red-50 text-red-600 hover:bg-red-100 ring-1 ring-red-200'
    $modified = $modified -replace 'bg-red-700', 'bg-red-100'
    
    $modified = $modified -replace 'bg-amber-500 text-white', 'bg-amber-50 text-amber-600 hover:bg-amber-100 ring-1 ring-amber-200'
    $modified = $modified -replace 'bg-amber-600', 'bg-amber-100'

    $modified = $modified -replace 'bg-blue-600 text-white', 'bg-blue-50 text-blue-600 hover:bg-blue-100 ring-1 ring-blue-200'
    $modified = $modified -replace 'bg-blue-700', 'bg-blue-100'
    
    if ($content -ne $modified) {
        Set-Content -Path $file.FullName -Value $modified
        Write-Host "Tidied: $($file.FullName)"
    }
}
Write-Host "Done."
