# Export only public certificates already trusted by Windows, including any
# installed mail-scanning CA. Re-run after Windows/antivirus trust changes.
$ErrorActionPreference = 'Stop'
$taskRoot = Split-Path $PSScriptRoot -Parent
$taskCertDirectory = Join-Path $taskRoot '.tools/php/certs'
New-Item -ItemType Directory -Force $taskCertDirectory | Out-Null
$taskCerts = @(Get-ChildItem Cert:\LocalMachine\Root; Get-ChildItem Cert:\CurrentUser\Root) | Sort-Object Thumbprint -Unique
$taskPem = foreach ($taskCert in $taskCerts) {
    "-----BEGIN CERTIFICATE-----`n" + [Convert]::ToBase64String($taskCert.RawData, [Base64FormattingOptions]::InsertLineBreaks) + "`n-----END CERTIFICATE-----"
}
[IO.File]::WriteAllText((Join-Path $taskCertDirectory 'windows-roots.pem'), ($taskPem -join "`n"), [Text.Encoding]::ASCII)
Write-Output ('Exported ' + $taskCerts.Count + ' trusted public root certificates.')
