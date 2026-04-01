<?php
header('Content-Type: application/json');

$yil = $_GET['yil'] ?? '2024';
$type = $_GET['type'] ?? 'brand';
$brandId = $_GET['brandId'] ?? '';
$modelId = $_GET['modelId'] ?? ''; // Bu artık model listesinden gelen ID olacak

if ($type == 'brand') {
    $url = "https://www.tsb.org.tr/InsuranceData/GetVehicleBrandList?VehicleYear=" . $yil;
} elseif ($type == 'model') {
    $url = "https://www.tsb.org.tr/InsuranceData/GetVehicleModelList?VehicleYear=$yil&VehicleBrandId=$brandId";
} else {
    // SENİN VERDİĞİN YENİ FİYAT API LİNKİ
    $url = "https://www.tsb.org.tr/InsuranceData/GetInsuranceDatas?VehicleYear=$yil&VehicleModelId=$modelId";
}

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_USERAGENT => "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"
]);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
