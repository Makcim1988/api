<?php
/*$host = 'sql308.infinityfree.com'; // имя хоста
$user = 'if0_39709179';      // имя пользователя
$pass = 'Nx7Td4aZ7COSuU3';          // пароль
$name = 'if0_39709179_api';       // имя базы данных
	
$link = mysqli_connect($host, $user, $pass, $name);


header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');

    if(empty($_GET) || !isset($_GET['token']) && $_GET['token'] !== '9f2c7a4e1b8d3f6a0c5e2d7b4a9f8c1e') {
        echo "Специальный токен для получения данных не задан, либо задан неверно. Для получения токена необходимо обратиться к документации к API.";
    } else {
        if($link) {
            mysqli_set_charset($link, "utf8mb4");
            $query = "SELECT * FROM shop";
            $result = mysqli_query($link, $query) or die(mysqli_error($link));

            for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

            $shop = $data;
            echo json_encode($shop, JSON_UNESCAPED_UNICODE);
        } else {
            echo "Соединенине с базой данных не установлено!";
        }
    }*/
    

$host = 'localhost'; // host name
$user = 'mockprxby';      // username
$pass = 'Nsz6XndMqg';          // password
$name = 'db_mockprxby';       // database name
	
$link = mysqli_connect($host, $user, $pass, $name);


header('Content-Type: application/json; charset=utf-8');

    if(empty($_GET) || !isset($_GET['token']) || $_GET['token'] !== '9f2c7a4e1b8d3f6a0c5e2d7b4a9f8c1e') {
        echo "Special token for getting data is not set or is incorrect. To get the token, you need to refer to the API documentation.";
    } else {
        if($link) {
            mysqli_set_charset($link, "utf8mb4");
            $query = "SELECT * FROM shop";
            $result = mysqli_query($link, $query) or die(mysqli_error($link));

            for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

            $shop = $data;
            echo json_encode($shop, JSON_UNESCAPED_UNICODE);
        } else {
            echo "Database connection not established!";
        }
    }


    