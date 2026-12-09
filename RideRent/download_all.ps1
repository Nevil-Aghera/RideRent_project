$headers = @{
    "User-Agent" = "RideRentPlatform/1.0 (support@riderent.com) Mozilla/5.0"
}

$items = @{
    "hyundai-i20.jpg" = "https://upload.wikimedia.org/wikipedia/commons/f/fe/2020_Hyundai_i20_1.5_Asta_%28O%29_Diesel_%28India%29_front_view.png"
    "tata-punch.jpg" = "https://upload.wikimedia.org/wikipedia/commons/1/1e/2021_Tata_Punch_Creative_%28India%29_front_view_01.png"
    "bajaj-pulsar-150.jpg" = "https://upload.wikimedia.org/wikipedia/commons/5/59/Bajaj_Pulsar_150%2C_2003.jpg"
    "suzuki-access-125.jpg" = "https://upload.wikimedia.org/wikipedia/commons/7/78/Suzuki_Access_125%2C_2023.jpg"
    "hero-splendor.jpg" = "https://upload.wikimedia.org/wikipedia/commons/5/52/Hero_Splendor_XTEC_2022.png"
    "tvs-apache-rtr-160.jpg" = "https://upload.wikimedia.org/wikipedia/commons/e/ea/Apache_RTR_160.jpg"
    "bajaj-dominar-400.jpg" = "https://upload.wikimedia.org/wikipedia/commons/d/d4/Dominar_400_Naked_cruiser.jpg"
}

$beDir = "c:\xampp\htdocs\RideRent\backend\public\images\vehicles\"
$feDir = "c:\xampp\htdocs\RideRent\frontend\public\images\vehicles\"

foreach ($pair in $items.GetEnumerator()) {
    $file = $pair.Key
    $url = $pair.Value
    Write-Host "Downloading $file from $url..."
    try {
        $bePath = Join-Path $beDir $file
        $fePath = Join-Path $feDir $file
        Invoke-WebRequest -Uri $url -Headers $headers -OutFile $bePath -TimeoutSec 30
        Copy-Item -Path $bePath -Destination $fePath -Force
        $len = (Get-Item $bePath).Length
        Write-Host "Saved $file ($len bytes)"
    } catch {
        Write-Host "Error downloading $($file): $_"
    }
}
Write-Host "All downloads completed."
