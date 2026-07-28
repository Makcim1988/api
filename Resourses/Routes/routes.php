<?php

$routes = [
    		'' => ['controller' => 'MainController', 'method' => 'index'],
           '/' => ['controller' => 'MainController', 'method' => 'index'],
           '/about' => ['controller' => 'MainController', 'method' => 'about'],
           '/random-number' => ['controller' => 'MainController', 'method' => 'randomNumber'],
           '/random-number/api' => ['controller' => 'MainController', 'method' => 'randomNumberAPI'],
           '/prediction' => ['controller' => 'MainController', 'method' => 'randomPrediction'],
            '/prediction/api' => ['controller' => 'MainController', 'method' => 'randomPredictionAPI'],
           '/horoscope' => ['controller' => 'MainController', 'method' => 'horoscope'],
           '/horoscope/api' => ['controller' => 'MainController', 'method' => 'horoscopeAPI'],
    		'/weather' => ['controller' => 'MainController', 'method' => 'weather'],
           '/weather/api' => ['controller' => 'MainController', 'method' => 'weatherAPI'],
    		'/purchases' => ['controller' => 'MainController', 'method' => 'purchases'],
           '/purchases/api' => ['controller' => 'MainController', 'method' => 'purchasesAPI'],
    		'/shop' => ['controller' => 'MainController', 'method' => 'shop'],
           '/shop/api' => ['controller' => 'MainController', 'method' => 'shopAPI'],
    		'/meta' => ['controller' => 'MainController', 'method' => 'meta'],
    		'/meta/api' => ['controller' => 'MainController', 'method' => 'metaAPI'],
    		'/news' => ['controller' => 'MainController', 'method' => 'news'],
    		'/news/api' => ['controller' => 'MainController', 'method' => 'newsAPI'],
    		'/exchange' => ['controller' => 'MainController', 'method' => 'exchange'],
    		'/exchange/api' => ['controller' => 'MainController', 'method' => 'exchangeAPI'],
    		'/calculator' => ['controller' => 'MainController', 'method' => 'calculate'],
    		'/calculator/api' => ['controller' => 'MainController', 'method' => 'calculateAPI'],
          ];

return $routes;