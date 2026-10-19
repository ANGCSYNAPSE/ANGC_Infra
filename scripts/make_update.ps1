<#
  Builds the two small update zips for hPanel from what changed in git.

  Usage (from the project folder):
    powershell -File scripts/make_update.ps1 -Since <commit-or-branch>

  -Since   The commit that is already live on the server (default: HEAD, i.e.
           only uncommitted changes). Committed changes after it AND any
           uncommitted changes are included.

  Output (project folder):
    update-<stamp>-app.zip     entries relative to app/     -> extract into app
    update-<stamp>-public.zip  entries relative to public/  -> extract into public

  Backup copies (-old, -2026..., .bak, .sql) and user uploads are skipped.
#>
param([string]$Since = 'HEAD')

$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
Add-Type -AssemblyName System.IO.Compression.FileSystem

if (-not (Test-Path 'app\Config\Paths.php')) {
    throw "The app folder is missing from $(Get-Location). Restore it (Recycle Bin, or: git checkout -- app) before building an update - otherwise the zip would have no app files."
}

$changed = @(git diff --name-only $Since --) + @(git ls-files --others --exclude-standard) |
    Where-Object { $_ } | Sort-Object -Unique
$skip = '(?i)(-old|-\d{6,9}|-\d\.php$|-phi|withoutPG|\.bak|\.sql$|_old|/uploads/|/writable/)'

$stamp = Get-Date -Format 'yyyyMMdd-HHmm'
foreach ($dir in 'app', 'public') {
    $files = $changed | Where-Object { $_ -like "$dir/*" -and $_ -notmatch $skip -and (Test-Path -LiteralPath $_) }
    if (-not $files) { Write-Output "${dir}: no changes"; continue }
    $zipPath = Join-Path (Get-Location) "update-$stamp-$dir.zip"
    $zip = [IO.Compression.ZipFile]::Open($zipPath, 'Create')
    foreach ($f in $files) {
        $entry = $f.Substring($dir.Length + 1)
        [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, (Resolve-Path -LiteralPath $f).Path, $entry, 'Optimal') | Out-Null
    }
    $zip.Dispose()
    Write-Output "${dir}: $($files.Count) file(s) -> $(Split-Path $zipPath -Leaf)"
    $files | ForEach-Object { "   $_" }
}
