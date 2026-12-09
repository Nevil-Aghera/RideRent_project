$headers = @{"User-Agent" = "RideRentPlatform/1.0 (test@riderent.com) Mozilla/5.0"}
$urls = @{
    "hero-splendor.jpg" = "https://upload.wikimedia.org/wikipedia/commons/0/09/Hero_Honda_Splendor_2007.jpg"
    "tvs-apache-rtr-160.jpg" = "https://upload.wikimedia.org/wikipedia/commons/2/2f/Apache_150.jpg"
    "bajaj-dominar-400.jpg" = "https://upload.wikimedia.org/wikipedia/commons/1/15/Bajaj-NS400Z.jpg"
}

foreach ($k in $urls.Keys) {
    $u = $urls[$k]
    $bePath = "c:\xampp\htdocs\RideRent\backend\public\images\vehicles\$k"
    $fePath = "c:\xampp\htdocs\RideRent\frontend\public\images\vehicles\$k"
    try {
        Invoke-WebRequest -Uri $u -Headers $headers -OutFile $bePath -TimeoutSec 30
        Copy-Item -Path $bePath -Destination $fePath -Force
        $len = (Get-Item $bePath).Length
        Write-Host "Success $k : $len bytes"
    } catch {
        Write-Host "Fail $k : $_"
    }
}
