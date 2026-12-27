$ErrorActionPreference = 'Stop'
$backendPath = Split-Path -Parent $PSScriptRoot
$envPath = Join-Path $backendPath '.env'
if (-not (Test-Path -LiteralPath $envPath)) { throw 'Khong tim thay .env' }
$email = Read-Host 'Nhap dia chi Gmail gui OTP'
if ($email -notmatch '^[^\s@"]+@gmail\.com$') { throw 'Dia chi Gmail khong hop le' }
$secret = Read-Host 'Nhap mat khau ung dung Google (16 ky tu)' -AsSecureString
$pointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secret)
try {
    $password = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($pointer) -replace '\s', ''
    if ($password -notmatch '^[a-zA-Z0-9]{16}$') { throw 'Mat khau ung dung phai gom 16 ky tu' }
    $values = @{
        MAIL_MAILER = 'smtp'
        MAIL_SCHEME = 'smtps'
        MAIL_HOST = 'smtp.gmail.com'
        MAIL_PORT = '465'
        MAIL_USERNAME = $email
        MAIL_PASSWORD = $password
        MAIL_FROM_ADDRESS = $email
        MAIL_FROM_NAME = '"Mai Van An Fruit Shop"'
    }
    $content = [IO.File]::ReadAllText($envPath)
    foreach ($key in $values.Keys) {
        $pattern = '(?m)^' + [regex]::Escape($key) + '=.*$'
        $line = $key + '=' + $values[$key]
        if ([regex]::IsMatch($content, $pattern)) {
            $content = [regex]::Replace($content, $pattern, [System.Text.RegularExpressions.MatchEvaluator]{ param($match) $line })
        } else {
            $content += "`r`n" + $line + "`r`n"
        }
    }
    [IO.File]::WriteAllText($envPath, $content, [Text.UTF8Encoding]::new($false))
} finally {
    [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($pointer)
    $password = $null
    $secret = $null
}
Push-Location $backendPath
try {
    php artisan config:clear
    if ($LASTEXITCODE -ne 0) { throw 'Khong xoa duoc cache cau hinh' }
} finally { Pop-Location }
Write-Host 'Da cau hinh Gmail SMTP trong .env. Khong chia se mat khau ung dung.'