<?php
/*header('Content-Type: application/json; charset=utf-8');

if (isset($_GET['date']) && isset($_GET['city'])) {
    $date = explode('.', $_GET['date']);
    $month = explode('.', $_GET['date'])[1];
    //echo $month;
    if (checkdate($date[1], $date[0], $date[2])) {
        if ($month === '12' || $month === '01' || $month === '02') {
        $conditions = ['Cloudy', 'Snowy', 'Windy'];
        $forecast = [
            'city' => $_GET['city'],
            'date' => $_GET['date'],
            'temperature' => ['min' => rand(-30, -10), 'max' => rand(-5, +3)],
            'condition' => $conditions[array_rand($conditions)],
            'wind' => ['speed_kph' => rand(10, 30), 'direction' => ['NW', 'W', 'NE', 'N'][rand(0, 3)]],
            'humidity_percent' => rand(75, 95)
        ];

        $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo $forecast;
        } elseif ($month === '03' || $month === '04' || $month === '05') {
            $conditions = ['Sunny', 'Cloudy', 'Rainy', 'Snowy', 'Windy'];
            $forecast = [
                'city' => $_GET['city'],
                'date' => $_GET['date'],
                'temperature' => ['min' => rand(-20, -5), 'max' => rand(-5, +20)],
                'condition' => $conditions[array_rand($conditions)],
                'wind' => ['speed_kph' => rand(8, 35), 'direction' => ['NW', 'W', 'NE', 'N', 'S', 'E'][rand(0, 5)]],
                'humidity_percent' => rand(75, 95)
            ];

            $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo $forecast;
        } elseif ($month === '06' || $month === '07' || $month === '08') {
            $conditions = ['Sunny', 'Cloudy', 'Rainy', 'Windy', 'Thunderstorm', 'Hot'];
            $forecast = [
                'city' => $_GET['city'],
                'date' => $_GET['date'],
                'temperature' => [
                    'min' => rand(12, 20),   
                    'max' => rand(21, 33)    
                ],
                'condition' => $conditions[array_rand($conditions)],
                'wind' => [
                    'speed_kph' => rand(5, 25),
                    'direction' => ['NW', 'W', 'NE', 'N', 'S', 'E'][rand(0, 5)]
                ],
                'humidity_percent' => rand(45, 75)
            ];

            $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo $forecast;
        } elseif ($month === '09' || $month === '10' || $month === '11') {
            $conditions = ['Sunny', 'Cloudy', 'Rainy', 'Windy', 'Fog', 'Drizzle'];
            $forecast = [
                'city' => $_GET['city'],
                'date' => $_GET['date'],
                'temperature' => [
                    'min' => rand(-3, 8),    
                    'max' => rand(5, 18)     
                ],
                'condition' => $conditions[array_rand($conditions)],
                'wind' => [
                    'speed_kph' => rand(5, 30),
                    'direction' => ['NW', 'W', 'NE', 'N', 'S', 'E'][rand(0, 5)]
                ],
                'humidity_percent' => rand(70, 95)
            ];

            $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo $forecast;
        }     
    } else {
        echo 'Дата введена не верно!';
    }
} else {
    echo 'Проверьте правильность GET-запроса';
}*/
    
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');

if (isset($_GET['date']) && isset($_GET['city'])) {
    $date = explode('.', $_GET['date']);
    $month = explode('.', $_GET['date'])[1];
    //echo $month;
    if (checkdate($date[1], $date[0], $date[2])) {
        if ($month === '12' || $month === '01' || $month === '02') {
        $conditions = ['Cloudy', 'Snowy', 'Windy'];
        $forecast = [
            'city' => $_GET['city'],
            'date' => $_GET['date'],
            'temperature' => ['min' => rand(-30, -10), 'max' => rand(-5, +3)],
            'condition' => $conditions[array_rand($conditions)],
            'wind' => ['speed_kph' => rand(10, 30), 'direction' => ['NW', 'W', 'NE', 'N'][rand(0, 3)]],
            'humidity_percent' => rand(75, 95)
        ];

        $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo $forecast;
        } elseif ($month === '03' || $month === '04' || $month === '05') {
            $conditions = ['Sunny', 'Cloudy', 'Rainy', 'Snowy', 'Windy'];
            $forecast = [
                'city' => $_GET['city'],
                'date' => $_GET['date'],
                'temperature' => ['min' => rand(-20, -5), 'max' => rand(-5, +20)],
                'condition' => $conditions[array_rand($conditions)],
                'wind' => ['speed_kph' => rand(8, 35), 'direction' => ['NW', 'W', 'NE', 'N', 'S', 'E'][rand(0, 5)]],
                'humidity_percent' => rand(75, 95)
            ];

            $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo $forecast;
        } elseif ($month === '06' || $month === '07' || $month === '08') {
            $conditions = ['Sunny', 'Cloudy', 'Rainy', 'Windy', 'Thunderstorm', 'Hot'];
            $forecast = [
                'city' => $_GET['city'],
                'date' => $_GET['date'],
                'temperature' => [
                    'min' => rand(12, 20),   
                    'max' => rand(21, 33)    
                ],
                'condition' => $conditions[array_rand($conditions)],
                'wind' => [
                    'speed_kph' => rand(5, 25),
                    'direction' => ['NW', 'W', 'NE', 'N', 'S', 'E'][rand(0, 5)]
                ],
                'humidity_percent' => rand(45, 75)
            ];

            $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo $forecast;
        } elseif ($month === '09' || $month === '10' || $month === '11') {
            $conditions = ['Sunny', 'Cloudy', 'Rainy', 'Windy', 'Fog', 'Drizzle'];
            $forecast = [
                'city' => $_GET['city'],
                'date' => $_GET['date'],
                'temperature' => [
                    'min' => rand(-3, 8),    
                    'max' => rand(5, 18)     
                ],
                'condition' => $conditions[array_rand($conditions)],
                'wind' => [
                    'speed_kph' => rand(5, 30),
                    'direction' => ['NW', 'W', 'NE', 'N', 'S', 'E'][rand(0, 5)]
                ],
                'humidity_percent' => rand(70, 95)
            ];

            $forecast = json_encode($forecast, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            echo $forecast;
        }     
    } else {
        echo 'Date entered incorrectly!';
    }
} else {
    echo 'Check the correctness of the GET request';
}

