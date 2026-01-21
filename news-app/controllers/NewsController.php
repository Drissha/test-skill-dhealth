<?php

namespace app\controllers;

use yii\web\Controller;

class NewsController extends Controller
{
    public function actionIndex()
    {
        $apiKey = '8968fcfd382a4eb4883d2563a9fbabf8';
        $url = "https://newsapi.org/v2/top-headlines?country=us&pageSize=10&apiKey={$apiKey}";

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        $articles = $data['articles'] ?? [];

        return $this->render('index', [
            'articles' => $articles
        ]);
    }
}
