<?php
/*header('Content-Type: application/json; charset=utf-8');

$exchangeToday = file_get_contents('https://api.nbrb.by/exrates/rates?periodicity=0');

if(!empty($_GET) && isset($_GET['date'])) {    
    $today = strtotime(date('d.m.Y')); 
	$userdate = strtotime(str_replace('.', '-', $_GET['date']));
    
    if($userdate <= $today) {
        $dateFormat = date("Y-m-d", $userdate);
        $url = 'https://api.nbrb.by/exrates/rates?ondate=' . $dateFormat . '&periodicity=0';
        $exchangeOnDate = file_get_contents($url);
        echo $exchangeOnDate;
    } else {
    	echo json_encode(['error' => 'Запрашиваемая дата еще не наступила.']);
    }
} else {
    echo $exchangeToday;
}*/

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');

// Function to generate mock exchange rate data
function generateMockExchangeRates($date = null) {
    $baseDate = $date ? strtotime($date) : time();
    
    // Base rates for major currencies (approximate values)
    $baseRates = [
        'USD' => ['rate' => 2.5, 'scale' => 1, 'name' => 'US Dollar'],
        'EUR' => ['rate' => 2.7, 'scale' => 1, 'name' => 'Euro'],
        'RUB' => ['rate' => 3.2, 'scale' => 100, 'name' => 'Russian Ruble'],
        'PLN' => ['rate' => 0.6, 'scale' => 1, 'name' => 'Polish Zloty'],
        'UAH' => ['rate' => 0.07, 'scale' => 1, 'name' => 'Ukrainian Hryvnia'],
        'CNY' => ['rate' => 0.35, 'scale' => 1, 'name' => 'Chinese Yuan'],
        'GBP' => ['rate' => 3.1, 'scale' => 1, 'name' => 'British Pound'],
        'JPY' => ['rate' => 0.018, 'scale' => 1, 'name' => 'Japanese Yen']
    ];
    
    // Add small random variation for realism
    $result = [];
    foreach ($baseRates as $currency => $data) {
        $variation = mt_rand(-10, 10) / 1000; // ±1% variation
        $rate = $data['rate'] * (1 + $variation);
        
        // Форматируем число и оставляем как строку
        $formattedRate = number_format($rate, 4, '.', '');
        
        $result[] = [
            'Cur_ID' => mt_rand(100, 999),
            'Date' => date('Y-m-d\TH:i:s', $baseDate),
            'Cur_Abbreviation' => $currency,
            'Cur_Scale' => $data['scale'],
            'Cur_Name' => $data['name'],
            'Cur_OfficialRate' => $formattedRate
        ];
    }
    
    return $result;
}

// Main logic
if(!empty($_GET) && isset($_GET['date'])) {    
    $today = strtotime(date('d.m.Y')); 
    $userDate = strtotime(str_replace('.', '-', $_GET['date']));
    
    if($userDate <= $today) {
        $dateFormat = date("Y-m-d", $userDate);
        $mockData = generateMockExchangeRates($dateFormat);
        echo json_encode($mockData, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['error' => 'The requested date has not yet arrived.'], JSON_UNESCAPED_UNICODE);
    }
} else {
    // Return data for today
    $mockData = generateMockExchangeRates();
    echo json_encode($mockData, JSON_UNESCAPED_UNICODE);
}
?>




