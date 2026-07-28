<?php
/*$host = 'sql308.infinityfree.com'; // имя хоста
$user = 'if0_39709179';      // имя пользователя
$pass = 'Nx7Td4aZ7COSuU3';          // пароль
$name = 'if0_39709179_api';       // имя базы данных
	
$link = mysqli_connect($host, $user, $pass, $name);
mysqli_set_charset($link, "utf8mb4");

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');

        if (empty($_GET)) {
            echo "GET-параметры не заданы. Для получения данных выполните GET-запрос согласно документации";
        } 

    if(isset($_GET['purchases']) && $_GET['purchases'] === 'all') {
        $query = "SELECT * FROM purchases";
        $result = mysqli_query($link, $query) or die(mysqli_error($link));

        for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);
        
        $purchases = ["purchases" => $data];
        echo json_encode($purchases, JSON_UNESCAPED_UNICODE);
    }  

    if(isset($_GET['date'])) {
        $date = $_GET['date'];
        $query1 = "SELECT item_name, amount FROM purchases WHERE purchased_at='$date'";
        $result1 = mysqli_query($link, $query1) or die(mysqli_error($link));

        for ($data = []; $row = mysqli_fetch_assoc($result1); $data[] = $row);

        $query2 = "SELECT SUM(amount) AS total FROM purchases WHERE purchased_at='$date'";
        $result2 = mysqli_query($link, $query2) or die(mysqli_error($link));
        $row2 = mysqli_fetch_assoc($result2);
        $total = $row2['total'];

        $purchases = ["Purchases on $date" => $data];
        $sum = ["Total purchases on $date" => $total];
        echo json_encode($purchases, JSON_UNESCAPED_UNICODE);
        echo json_encode($sum, JSON_UNESCAPED_UNICODE);
        
    }  

    if(isset($_GET['date1']) && isset($_GET['date2'])) {
        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];
        $query1 = "SELECT item_name, amount FROM purchases WHERE purchased_at BETWEEN '$date1' AND '$date2'";
        $result1 = mysqli_query($link, $query1) or die(mysqli_error($link));

        for ($data = []; $row = mysqli_fetch_assoc($result1); $data[] = $row);

        $query2 = "SELECT SUM(amount) AS total FROM purchases WHERE purchased_at BETWEEN '$date1' AND '$date2'";
        $result2 = mysqli_query($link, $query2) or die(mysqli_error($link));
        $row2 = mysqli_fetch_assoc($result2);
        $total = $row2['total'];

        $purchases = ["Purchases on $date" => $data];
        $sum = ["Total purchases from $date1 to $date2" => $total];

        echo json_encode($purchases, JSON_UNESCAPED_UNICODE);
        echo json_encode($sum, JSON_UNESCAPED_UNICODE);
    }  */
    
$host = 'localhost'; // host name
$user = 'mockprxby';      // username
$pass = 'Nsz6XndMqg';          // password
$name = 'db_mockprxby';       // database name
	
$link = mysqli_connect($host, $user, $pass, $name);
mysqli_set_charset($link, "utf8mb4");

header('Content-Type: application/json; charset=utf-8');

        if (empty($_GET)) {
            echo "GET parameters are not set. To get data, execute a GET request according to the documentation";
        } 

    if(isset($_GET['purchases']) && $_GET['purchases'] === 'all') {
        $query = "SELECT * FROM purchases";
        $result = mysqli_query($link, $query) or die(mysqli_error($link));

        for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);
        
        $purchases = ["purchases" => $data];
        echo json_encode($purchases, JSON_UNESCAPED_UNICODE);
    }  

    if(isset($_GET['date'])) {
        $date = $_GET['date'];
        $query1 = "SELECT item_name, amount FROM purchases WHERE purchased_at='$date'";
        $result1 = mysqli_query($link, $query1) or die(mysqli_error($link));

        for ($data = []; $row = mysqli_fetch_assoc($result1); $data[] = $row);

        $query2 = "SELECT SUM(amount) AS total FROM purchases WHERE purchased_at='$date'";
        $result2 = mysqli_query($link, $query2) or die(mysqli_error($link));
        $row2 = mysqli_fetch_assoc($result2);
        $total = $row2['total'];

        $purchases = ["Purchases on $date" => $data];
        $sum = ["Total purchases on $date" => $total];
        echo json_encode($purchases, JSON_UNESCAPED_UNICODE);
        echo json_encode($sum, JSON_UNESCAPED_UNICODE);
        
    }  

    if(isset($_GET['date1']) && isset($_GET['date2'])) {
        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];
        $query1 = "SELECT item_name, amount FROM purchases WHERE purchased_at BETWEEN '$date1' AND '$date2'";
        $result1 = mysqli_query($link, $query1) or die(mysqli_error($link));

        for ($data = []; $row = mysqli_fetch_assoc($result1); $data[] = $row);

        $query2 = "SELECT SUM(amount) AS total FROM purchases WHERE purchased_at BETWEEN '$date1' AND '$date2'";
        $result2 = mysqli_query($link, $query2) or die(mysqli_error($link));
        $row2 = mysqli_fetch_assoc($result2);
        $total = $row2['total'];

        $purchases = ["Purchases from $date1 to $date2" => $data];
        $sum = ["Total purchases from $date1 to $date2" => $total];

        echo json_encode($purchases, JSON_UNESCAPED_UNICODE);
        echo json_encode($sum, JSON_UNESCAPED_UNICODE);
    }
