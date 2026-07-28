<?php
/*namespace App\Controllers;

use Core\Controller;
use Core\View;

class MainController extends Controller
{
    public function index() 
    {
        $data = array(
                        "title" => "API для учебных проектов | Главная страница",
                        "description"  => "Каталог бесплатных API для учебных и тестовых проектов: 
                        погода, фильмы, книги, пользователи, финансы и многое другое. 
                        Без регистрации и ограничений — идеально для студентов и разработчиков.",
                    );

        return View::view('header', 'main', 'footer', $data);
    }

    public function about() 
    {
        $data = array(
                        "title" => "API для учебных проектов | О проекте",
                        "description"  => "Информация о каталоге бесплатных API для учебных и тестовых проектов: 
                        погода, фильмы, книги, пользователи, финансы и многое другое.",
                    );

        return View::view('header', 'about', 'footer', $data);
    }

    public function randomNumber() 
    {

        $data = array(
                        "title" => "API для генерации случайного числа от 1 до 6",
                        "description"  => "API для генерации случайного числа от 1 до 6 для учебных и тестовых проектов",
                    );

        return View::view('header', 'random-number', 'footer', $data);
    }

    public function randomNumberAPI() 
    {
        require 'Storage/Api/random-number.php';
        exit;
    }

    public function randomPrediction() 
    {

        $data = array(
                        "title" => "API для генерации случайного предсказания",
                        "description"  => "API для генерации случайного предсказания для учебных и тестовых проектов",
                    );

        return View::view('header', 'prediction', 'footer', $data);
    }

    public function randomPredictionAPI() 
    {
        require 'Storage/Api/prediction.php';
        exit;
    }

    public function horoscope() 
    {

        $data = array(
                        "title" => "API для генерации гороскопов",
                        "description"  => "API для генерации гороскопов для учебных и тестовых проектов",
                    );

        return View::view('header', 'horoscope', 'footer', $data);
    }

    public function horoscopeAPI() 
    {
        require 'Storage/Api/horoscope.php';
        exit;
    }
    
    public function weather() 
    {

        $data = array(
                        "title" => "API для генерации прогноза погоды",
                        "description"  => "API для генерации прогноза погоды для учебных и тестовых проектов",
                    );

        return View::view('header', 'weather', 'footer', $data);
    }

    public function weatherAPI() 
    {
        require 'Storage/Api/weather.php';
        exit;
    }
    
    public function purchases() 
    {

        $data = array(
                        "title" => "API для генерации покупок",
                        "description"  => "API для генерации покупок для учебных и тестовых проектов",
                    );

        return View::view('header', 'purchases', 'footer', $data);
    }

    public function purchasesAPI() 
    {
        require 'Storage/Api/purchases.php';
        exit;
    }
    
    public function shop() 
    {

        $data = array(
                        "title" => "API для генерации данных для магазина телефонов.",
                        "description"  => "API для генерации данных для магазина телефонов для учебных и тестовых проектов",
                    );

        return View::view('header', 'shop', 'footer', $data);
    }

    public function shopAPI() 
    {
        require 'Storage/Api/shop.php';
        exit;
    }
    
    public function meta() 
    {

        $data = array(
                        "title" => "API для получения мета-данных по URL",
                        "description"  => "API для получения мета-данных по URL для учебных и тестовых проектов",
                    );

        return View::view('header', 'meta', 'footer', $data);
    }

    public function metaAPI() 
    {
        require 'Storage/Api/meta.php';
        exit;
    }
    
    public function news() 
    {

        $data = array(
                        "title" => "API для получения новостей в формате XML",
                        "description"  => "API для получения  новостей в формате XML для учебных и тестовых проектов",
                    );

        return View::view('header', 'news', 'footer', $data);
    }

    public function newsAPI() 
    {
        require 'Storage/Api/news.php';
        exit;
    }
    
    public function exchange() 
    {

        $data = array(
                        "title" => "API для получения курса белорусского рубля",
                        "description"  => "API для получения  курса белорусского рубля для учебных и тестовых проектов",
                    );

        return View::view('header', 'exchange', 'footer', $data);
    }

    public function exchangeAPI() 
    {
        require 'Storage/Api/exchange.php';
        exit;
    }
}*/
    
namespace App\Controllers;

use Core\Controller;
use Core\View;

class MainController extends Controller
{
    public function index() 
    {
        $data = array(
                        "title" => "API for Educational Projects | Main Page",
                        "description"  => "Catalog of free APIs for educational and test projects: 
                        weather, movies, books, users, finance and much more. 
                        No registration or limitations — perfect for students and developers.",
                    );

        return View::view('header', 'main', 'footer', $data);
    }

    public function about() 
    {
        $data = array(
                        "title" => "API for Educational Projects | About Project",
                        "description"  => "Information about the catalog of free APIs for educational and test projects: 
                        weather, movies, books, users, finance and much more.",
                    );

        return View::view('header', 'about', 'footer', $data);
    }

    public function randomNumber() 
    {

        $data = array(
                        "title" => "API for Generating Random Number from 1 to 6",
                        "description"  => "API for generating random numbers from 1 to 6 for educational and test projects",
                    );

        return View::view('header', 'random-number', 'footer', $data);
    }

    public function randomNumberAPI() 
    {
        require 'Storage/Api/random-number.php';
        exit;
    }

    public function randomPrediction() 
    {

        $data = array(
                        "title" => "API for Generating Random Prediction",
                        "description"  => "API for generating random predictions for educational and test projects",
                    );

        return View::view('header', 'prediction', 'footer', $data);
    }

    public function randomPredictionAPI() 
    {
        require 'Storage/Api/prediction.php';
        exit;
    }

    public function horoscope() 
    {

        $data = array(
                        "title" => "API for Generating Horoscopes",
                        "description"  => "API for generating horoscopes for educational and test projects",
                    );

        return View::view('header', 'horoscope', 'footer', $data);
    }

    public function horoscopeAPI() 
    {
        require 'Storage/Api/horoscope.php';
        exit;
    }
    
    public function weather() 
    {

        $data = array(
                        "title" => "API for Generating Weather Forecast",
                        "description"  => "API for generating weather forecasts for educational and test projects",
                    );

        return View::view('header', 'weather', 'footer', $data);
    }

    public function weatherAPI() 
    {
        require 'Storage/Api/weather.php';
        exit;
    }
    
    public function purchases() 
    {

        $data = array(
                        "title" => "API for Generating Purchases",
                        "description"  => "API for generating purchases for educational and test projects",
                    );

        return View::view('header', 'purchases', 'footer', $data);
    }

    public function purchasesAPI() 
    {
        require 'Storage/Api/purchases.php';
        exit;
    }
    
    public function shop() 
    {

        $data = array(
                        "title" => "API for Generating Phone Store Data",
                        "description"  => "API for generating phone store data for educational and test projects",
                    );

        return View::view('header', 'shop', 'footer', $data);
    }

    public function shopAPI() 
    {
        require 'Storage/Api/shop.php';
        exit;
    }
    
    public function meta() 
    {

        $data = array(
                        "title" => "API for Getting URL Meta Data",
                        "description"  => "API for getting URL meta data for educational and test projects",
                    );

        return View::view('header', 'meta', 'footer', $data);
    }

    public function metaAPI() 
    {
        require 'Storage/Api/meta.php';
        exit;
    }
    
    public function news() 
    {

        $data = array(
                        "title" => "API for Getting News in XML Format",
                        "description"  => "API for getting news in XML format for educational and test projects",
                    );

        return View::view('header', 'news', 'footer', $data);
    }

    public function newsAPI() 
    {
        require 'Storage/Api/news.php';
        exit;
    }
    
    public function exchange() 
    {

        $data = array(
                        "title" => "API for Getting Exchange Rates",
                        "description"  => "API for getting exchange rates for educational and test projects",
                    );

        return View::view('header', 'exchange', 'footer', $data);
    }

    public function exchangeAPI() 
    {
        require 'Storage/Api/exchange.php';
        exit;
    }
    
    public function calculate() 
    {
        $data = array(
            "title" => "API for Performing Calculations",
            "description" => "API for performing basic arithmetic operations (addition, subtraction, multiplication, division) for educational and test projects",
        );

        return View::view('header', 'calculator', 'footer', $data);
    }

    public function calculateAPI() 
    {
        require 'Storage/Api/calculator.php';
        exit;
    }
}