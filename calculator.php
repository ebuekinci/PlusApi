<?php
header('Content-Type: application/json');
// calculator.php başına ekle:
if(isset($_POST['expertise'])) {
    $_POST['expertise'] = json_decode($_POST['expertise'], true);
}
// API'ye dışardan gelecek veriler
$basePrice = $_POST['base_price'] ?? 0; // TSB'den gelen ham fiyat
$km = $_POST['km'] ?? 0;
$marketStatus = $_POST['market_status'] ?? 'normal'; // fast, normal, slow
$expertise = $_POST['expertise'] ?? []; // Parça bazlı durumlar

// --- KATSAYI AYARLARI (Yarın buradan kolayca güncelleyebilirsin) ---
$config = [
    'market' => [
        'fast'   => 1.00, // Değer düşürme (Fiat vb.)
        'normal' => 0.97, // %3 düşüş
        'slow'   => 0.92  // %8 düşüş (Chevrolet vb.)
    ],
    'km_penalty' => [
        'per_10k' => 0.005 // Her 10 bin km için %0.5 düşüş (Örnek)
    ],
    'parts' => [
        'tavan'  => ['weight' => 0.20, 'label' => 'Tavan'], // En kritik parça
        'kaput'  => ['weight' => 0.12, 'label' => 'Kaput'],
        'kapi_sol_on'  => ['weight' => 0.05, 'label' => 'Sol Ön Kapı'],
        'kapi_sol_arka'=> ['weight' => 0.05, 'label' => 'Sol Arka Kapı'],
        'kapi_sag_on'  => ['weight' => 0.05, 'label' => 'Sağ Ön Kapı'],
        'kapi_sag_arka'=> ['weight' => 0.05, 'label' => 'Sağ Arka Kapı']
    ],
    'status_multiplier' => [
        'orijinal' => 0.00, // Düşüş yok
        'lokal'    => 0.20, // Parça ağırlığının %20'si kadar düşüş
        'boyali'   => 0.50, // Parça ağırlığının %50'si kadar düşüş
        'degisen'  => 1.00  // Parça ağırlığının %100'ü (Tam düşüş)
    ]
];

// --- HESAPLAMA BAŞLIYOR ---
$currentPrice = $basePrice;

// 1. Piyasa Durumu Etkisi
$currentPrice *= $config['market'][$marketStatus];

// 2. Kilometre Etkisi
$kmStep = floor($km / 10000);
$kmLoss = $currentPrice * ($kmStep * $config['km_penalty']['per_10k']);
$currentPrice -= $kmLoss;

// 3. Ekspertiz Etkisi
$totalExpertiseLoss = 0;
foreach ($expertise as $part => $status) {
    if (isset($config['parts'][$part]) && isset($config['status_multiplier'][$status])) {
        $partWeight = $config['parts'][$part]['weight'];
        $statusMultiplier = $config['status_multiplier'][$status];

        // Parça bazlı düşüş: (Fiyat * Parça Ağırlığı * İşlem Katsayısı)
        $totalExpertiseLoss += ($currentPrice * $partWeight * $statusMultiplier);
    }
}
$finalPrice = $currentPrice - $totalExpertiseLoss;

// Sonucu dön
echo json_encode([
    'status' => 'success',
    'input_price' => $basePrice,
    'calculated_price' => round($finalPrice),
    'loss_amount' => round($basePrice - $finalPrice),
    'currency' => 'TL'
]);
