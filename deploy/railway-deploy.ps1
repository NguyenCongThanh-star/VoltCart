# Deploys VoltCart to Railway, step by step (see DOCUMENTATION/DEPLOY_RAILWAY.md).
# Run from the repository root in PowerShell:   powershell -ExecutionPolicy Bypass -File deploy\railway-deploy.ps1
# Safe to run again: steps that are already done are skipped.
# The only manual step is signing in to Railway in the browser.

$ErrorActionPreference = 'Continue'
$Repo     = 'NguyenCongThanh-star/VoltCart'
$Branch   = 'main'
$App      = 'voltcart'
$Volume   = '/app/CODE/storage/app/public'
$RepoRoot = Split-Path -Parent $PSScriptRoot
Set-Location $RepoRoot

function Write-Step($n, $text) { Write-Host ""; Write-Host "[$n/9] $text" -ForegroundColor Cyan }
function Stop-Deploy($text) { Write-Host $text -ForegroundColor Red; exit 1 }
function Get-Services { (railway service list --json 2>$null) -join "`n" }

# 1. Tools
Write-Step 1 'Checking the tools'
if (-not (Get-Command railway -ErrorAction SilentlyContinue)) {
    Write-Host 'Installing the Railway CLI (npm)...'
    npm install -g @railway/cli
}
railway --version

# 2. Sign in
Write-Step 2 'Signing in to Railway'
railway whoami 2>$null | Out-Null
if ($LASTEXITCODE -ne 0) {
    Write-Host 'A browser window opens: sign in with GitHub, then come back here.' -ForegroundColor Yellow
    railway login
    if ($LASTEXITCODE -ne 0) { Stop-Deploy 'Sign-in failed.' }
}
railway whoami

# 3. Project
Write-Step 3 'Project'
railway status 2>$null | Out-Null
if ($LASTEXITCODE -ne 0) {
    railway init --name VoltCart
    if ($LASTEXITCODE -ne 0) { Stop-Deploy 'Could not create the project.' }
} else {
    Write-Host 'This folder is already linked to a Railway project:'
    railway status
}

# 4. MySQL
Write-Step 4 'MySQL database'
if ((Get-Services) -notmatch '(?i)"name"\s*:\s*"mysql[^"]*"') {
    railway add --database mysql
    if ($LASTEXITCODE -ne 0) { Stop-Deploy 'Could not add MySQL.' }
} else { Write-Host 'MySQL already exists.' }
$services = Get-Services
$mysqlName = if ($services -match '(?i)"name"\s*:\s*"(mysql[^"]*)"') { $Matches[1] } else { 'MySQL' }
Write-Host "Database service: $mysqlName"

# 5. App service from GitHub (Railway rebuilds on every push to main)
Write-Step 5 "App service '$App' from $Repo ($Branch)"
$fromGitHub = $true
if ($services -notmatch "`"name`"\s*:\s*`"$App`"") {
    railway add --service $App --repo $Repo --branch $Branch
    if ($LASTEXITCODE -ne 0) {
        Write-Host 'Railway cannot read the GitHub repository yet.' -ForegroundColor Yellow
        Write-Host 'Allow it: https://railway.com/account -> GitHub -> give access to the VoltCart repository,'
        Write-Host 'then run this script again. Or press Enter to upload this folder instead (no auto-deploy on push).'
        Read-Host | Out-Null
        railway add --service $App
        if ($LASTEXITCODE -ne 0) { Stop-Deploy 'Could not create the app service.' }
        $fromGitHub = $false
    }
} else { Write-Host "Service '$App' already exists." }

# 6. Volume for product images
Write-Step 6 "Volume at $Volume"
# `railway volume` needs the service ID (with the name the CLI crashes).
$appService = (Get-Services | ConvertFrom-Json) | Where-Object { $_.name -eq $App } | Select-Object -First 1
if (-not $appService) { Stop-Deploy "Service '$App' not found." }
if (-not ($appService.volumes | Where-Object { $_.mountPath -eq $Volume })) {
    railway volume --service $appService.id add --mount-path $Volume
    if ($LASTEXITCODE -ne 0) { Stop-Deploy 'Could not add the volume.' }
} else { Write-Host 'Volume already attached.' }

# 7. Public domain
Write-Step 7 'Public domain'
$domains = (railway domain list --service $App --json 2>$null) -join "`n"
if ($domains -notmatch '[a-z0-9-]+\.up\.railway\.app') {
    $domains = (railway domain --service $App --port 8080 --json) -join "`n"
}
if ($domains -notmatch '([a-z0-9-]+\.up\.railway\.app)') { Stop-Deploy "No domain found in: $domains" }
$Domain = $Matches[1]
Write-Host "Domain: https://$Domain" -ForegroundColor Green

# 8. Variables (APP_KEY is created here and never printed)
Write-Step 8 'Variables'
# A valid Laravel key is "base64:" + 32 random bytes (51 characters).
function Test-AppKey {
    $vars = (railway variable list --service $App --json 2>$null) -join "`n" | ConvertFrom-Json
    $k = [string]$vars.APP_KEY
    if ($k -notmatch '^base64:[A-Za-z0-9+/]{43}=$') { return $false }
    return ([Convert]::FromBase64String($k.Substring(7)).Length -eq 32)
}
if (-not (Test-AppKey)) {
    $bytes = New-Object byte[] 32
    [Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($bytes)
    $key = 'base64:' + [Convert]::ToBase64String($bytes)
    $OutputEncoding = [System.Text.Encoding]::ASCII   # no byte-order mark in front of the key
    $key | railway variable set APP_KEY --stdin --service $App --skip-deploys | Out-Null
    Remove-Variable key, bytes
    if (-not (Test-AppKey)) { Stop-Deploy 'APP_KEY was not stored correctly.' }
    Write-Host 'APP_KEY created.'
} else { Write-Host 'APP_KEY already set (kept).' }
$m = $mysqlName
railway variable set --service $App --skip-deploys `
    'APP_NAME=VoltCart' 'APP_ENV=production' 'APP_DEBUG=false' "APP_URL=https://$Domain" `
    'APP_LOCALE=vi' 'APP_FALLBACK_LOCALE=en' 'TRUSTED_PROXIES=*' 'PORT=8080' `
    'DB_CONNECTION=mysql' "DB_HOST=`${{$m.MYSQLHOST}}" "DB_PORT=`${{$m.MYSQLPORT}}" `
    "DB_DATABASE=`${{$m.MYSQLDATABASE}}" "DB_USERNAME=`${{$m.MYSQLUSER}}" "DB_PASSWORD=`${{$m.MYSQLPASSWORD}}" `
    'SESSION_DRIVER=database' 'SESSION_SECURE_COOKIE=true' 'CACHE_STORE=database' `
    'QUEUE_CONNECTION=database' 'FILESYSTEM_DISK=local' 'LOG_CHANNEL=stderr' 'LOG_LEVEL=warning' | Out-Null
if ($LASTEXITCODE -ne 0) { Stop-Deploy 'Could not set the variables.' }
Write-Host 'Variables set.'

# 9. Deploy and wait for the site
Write-Step 9 'Deploying (build takes a few minutes)'
if ($fromGitHub) {
    $ok = $false
    for ($i = 1; $i -le 6 -and -not $ok; $i++) {
        railway service redeploy --service $App --from-source --yes
        if ($LASTEXITCODE -eq 0) { $ok = $true } else { Start-Sleep -Seconds 20 }
    }
    if (-not $ok) { Stop-Deploy 'Could not start the deployment: see the Deployments tab in Railway.' }
} else {
    railway up --service $App --detach
}

Write-Host "Waiting for https://$Domain/up (up to 15 minutes)..."
$deadline = (Get-Date).AddMinutes(15)
while ((Get-Date) -lt $deadline) {
    try {
        $r = Invoke-WebRequest -Uri "https://$Domain/up" -UseBasicParsing -TimeoutSec 15
        if ($r.StatusCode -eq 200) {
            Write-Host ""
            Write-Host "VoltCart is online: https://$Domain" -ForegroundColor Green
            Write-Host 'Demo accounts: DOCUMENTATION/SETUP.md'
            exit 0
        }
    } catch { }
    Write-Host -NoNewline '.'
    Start-Sleep -Seconds 15
}
Write-Host ""
Write-Host 'Not online after 15 minutes. Recent logs:' -ForegroundColor Yellow
railway logs --service $App --lines 60
exit 1

