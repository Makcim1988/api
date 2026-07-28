<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = 'https://mock.ct.ws/Storage/Api/calculator.php';
    
    $data = http_build_query([
        'num1' => $_POST['num1'] ?? 'not_set',
        'num2' => $_POST['num2'] ?? 'not_set'
    ]);
    
    echo "<h3>Debug Info:</h3>";
    echo "URL: " . $url . "<br>";
    echo "Data to send: " . $data . "<br>";
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => $data,
            'ignore_errors' => true // Игнорировать HTTP ошибки
        ],
    ];
    
    $context = stream_context_create($options);
    
    try {
        $result = file_get_contents($url, false, $context);
        
        if ($result === FALSE) {
            echo "Error: Failed to get contents<br>";
            $error = error_get_last();
            echo "Last error: " . ($error['message'] ?? 'unknown') . "<br>";
        } else {
            echo "<h3>API Response:</h3>";
            echo "<pre>" . htmlspecialchars($result) . "</pre>";
        }
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "<br>";
    }
}
?>

<form method="POST">
    <input type="number" name="num1" value="15" required>
    <input type="number" name="num2" value="5" required>
    <button type="submit">Calculate</button>
</form>