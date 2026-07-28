<?php
header('Content-Type: application/xml; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$xml = simplexml_load_file(__DIR__ . '/../xml/news.xml');

if (!empty($_GET) && isset($_GET['date'])) {
    $day = substr($_GET['date'], 0, 2);
    $monthYear = substr($_GET['date'], 2, 8);

    $today = strtotime(date('d.m.Y'));
    $userdate = strtotime($_GET['date']);

    if ($userdate <= $today) {
        foreach ($xml->article as $article) {
            if ((string)$article['id'] === $day) {
                $article->addChild('date', $day . $monthYear);
                echo $article->asXML();
                exit;
            }
        }
    } else {
        echo '<root><error>The requested date has not yet arrived.</error></root>';
    }
} else {
    foreach ($xml->article as $article) {
        if ((string)$article['id'] === date('d')) {
            $article->addChild('date', date('d.m.Y'));
            echo $article->asXML();
            exit;
        }
    }
}
