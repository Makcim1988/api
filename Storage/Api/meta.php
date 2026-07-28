<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (isset($_GET['url'])) {
    $url = $_GET['url'];
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    $res = curl_exec($curl);
    curl_close($curl);

    $data = [];

    if (preg_match('/<title>(.*?)<\/title>/i', $res, $titles)) {
        $data['title'] = $titles[1];
    } else {
        $data['error_title'] = "Не удалось получить тайтл страницы";
    }

    if (preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\']([^"\']*)["\']/i', $res, $desc)) {
        $data['description'] = $desc[1];
    } else {
        $data['error_description'] = "Не удалось получить описание страницы";
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} else {
    echo json_encode(["error" => "Не передан параметр url"], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
