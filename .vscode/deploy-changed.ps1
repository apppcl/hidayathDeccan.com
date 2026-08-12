[CmdletBinding()]
param(
    [string[]]$Files,
    [switch]$IncludeUntracked,
    [switch]$SkipHttpCheck
)

Set-StrictMode -Version Latest
$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $PSScriptRoot
Set-Location $projectRoot

function Write-Step {
    param([string]$Message)

    Write-Host "`n=== $Message ===" -ForegroundColor Cyan
}

function Get-EncodedRemotePath {
    param(
        [string]$RemoteRoot,
        [string]$RelativePath
    )

    $normalizedRoot = $RemoteRoot.Trim()

    if ([string]::IsNullOrWhiteSpace($normalizedRoot)) {
        $normalizedRoot = "/"
    }

    $normalizedRoot = "/" + $normalizedRoot.Trim("/")

    if ($normalizedRoot -eq "/") {
        $normalizedRoot = ""
    }

    $segments = $RelativePath.Replace("\", "/").Split(
        "/",
        [System.StringSplitOptions]::RemoveEmptyEntries
    )

    $encodedSegments = foreach ($segment in $segments) {
        [Uri]::EscapeDataString($segment)
    }

    return "$normalizedRoot/$($encodedSegments -join '/')"
}

Write-Step "PROJECT"

Write-Host "Root: $projectRoot"
Write-Host "Branch: $(git branch --show-current)"
Write-Host "Commit: $(git log -1 --oneline)"

if (-not (Test-Path -LiteralPath ".git")) {
    throw "Git repository not found: $projectRoot"
}

Write-Step "LOCAL VALIDATION"

git diff --check

if ($LASTEXITCODE -ne 0) {
    throw "git diff --check failed. Deployment stopped."
}

$configPath = Join-Path $projectRoot ".vscode\sftp.json"

if (-not (Test-Path -LiteralPath $configPath)) {
    throw "SFTP configuration was not found: $configPath"
}

$config = Get-Content -LiteralPath $configPath -Raw |
    ConvertFrom-Json

$protocol = [string]$config.protocol
$hostName = [string]$config.host
$username = [string]$config.username
$password = [string]$config.password
$remoteRoot = [string]$config.remotePath

if ([string]::IsNullOrWhiteSpace($protocol)) {
    $protocol = "ftp"
}

if ([string]::IsNullOrWhiteSpace($hostName)) {
    throw "Host is missing from .vscode/sftp.json."
}

if ([string]::IsNullOrWhiteSpace($username)) {
    throw "Username is missing from .vscode/sftp.json."
}

if ([string]::IsNullOrWhiteSpace($password)) {
    throw "Password is missing from .vscode/sftp.json."
}

$port = if ($config.PSObject.Properties.Name -contains "port") {
    [int]$config.port
}
elseif ($protocol -eq "sftp") {
    22
}
else {
    21
}

if (-not $Files -or $Files.Count -eq 0) {
    Write-Step "DETECT CHANGED FILES"

    $detectedFiles = @(
        git diff --name-only --diff-filter=ACMRT HEAD
    )

    if ($IncludeUntracked) {
        $detectedFiles += @(
            git ls-files --others --exclude-standard
        )
    }

    $Files = @(
        $detectedFiles |
            Where-Object {
                -not [string]::IsNullOrWhiteSpace($_)
            } |
            Sort-Object -Unique
    )
}

if (-not $Files -or $Files.Count -eq 0) {
    Write-Host "No changed files require deployment." -ForegroundColor Yellow
    exit 0
}

$uploadFiles = @()

foreach ($relativeFile in $Files) {
    $normalizedFile = $relativeFile.Replace("/", "\")

    if ($normalizedFile.StartsWith(".git\") -or
        $normalizedFile.StartsWith(".vscode\")) {
        Write-Host "SKIP protected file: $relativeFile" -ForegroundColor Yellow
        continue
    }

    $localPath = Join-Path $projectRoot $normalizedFile

    if (-not (Test-Path -LiteralPath $localPath -PathType Leaf)) {
        Write-Host "SKIP missing/non-file: $relativeFile" -ForegroundColor Yellow
        continue
    }

    $uploadFiles += [PSCustomObject]@{
        Relative = $relativeFile.Replace("\", "/")
        Local    = (Resolve-Path -LiteralPath $localPath).Path
    }
}

if ($uploadFiles.Count -eq 0) {
    throw "No valid files remained for deployment."
}

Write-Step "FILES TO UPLOAD"

foreach ($upload in $uploadFiles) {
    $fileInfo = Get-Item -LiteralPath $upload.Local

    Write-Host (
        "{0} [{1:N0} bytes]" -f
        $upload.Relative,
        $fileInfo.Length
    )
}

Write-Step "UPLOAD"

foreach ($upload in $uploadFiles) {
    $remotePath = Get-EncodedRemotePath `
        -RemoteRoot $remoteRoot `
        -RelativePath $upload.Relative

    $remoteUrl = "${protocol}://${hostName}:${port}${remotePath}"

    Write-Host "Uploading: $($upload.Relative)"

    $curlArguments = @(
        "--ipv4",
        "--fail",
        "--show-error",
        "--silent",
        "--ftp-create-dirs",
        "--user",
        "${username}:${password}",
        "--upload-file",
        $upload.Local,
        $remoteUrl
    )

    & curl.exe @curlArguments

    if ($LASTEXITCODE -ne 0) {
        throw "Upload failed: $($upload.Relative)"
    }

    Write-Host "UPLOADED: $($upload.Relative)" -ForegroundColor Green
}

$password = $null
$config.password = $null

if (-not $SkipHttpCheck) {
    Write-Step "LIVE HTTP CHECK"

    $liveUrls = @(
        @{
            Name = "English"
            Url  = "https://hidayathdeccan.com/"
        },
        @{
            Name = "Arabic"
            Url  = "https://hidayathdeccan.com/?lang=ar"
        }
    )

    foreach ($check in $liveUrls) {
        $status = & curl.exe `
            --ipv4 `
            --silent `
            --show-error `
            --location `
            --output NUL `
            --write-out "%{http_code}" `
            $check.Url

        if ($LASTEXITCODE -ne 0) {
            throw "$($check.Name) HTTP request failed."
        }

        Write-Host "$($check.Name): HTTP $status"

        if ($status -ne "200") {
            throw "$($check.Name) returned HTTP $status."
        }
    }
}

Write-Step "DEPLOYMENT RESULT"

Write-Host "Uploaded files: $($uploadFiles.Count)" -ForegroundColor Green

foreach ($upload in $uploadFiles) {
    Write-Host "OK: $($upload.Relative)" -ForegroundColor Green
}

Write-Host "`nRemote PHP lint must still be run through the server terminal." `
    -ForegroundColor Yellow

Write-Host "`nDEPLOYMENT COMPLETED SUCCESSFULLY." `
    -ForegroundColor Green
