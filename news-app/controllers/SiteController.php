<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\RegisterForm;
use app\models\ContactForm;
use app\models\NewsReaction;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $apiKey = '8968fcfd382a4eb4883d2563a9fbabf8';
        $category = Yii::$app->request->get('category', 'general');
        $url = "https://newsapi.org/v2/top-headlines?country=us&pageSize=10&category=$category&apiKey=$apiKey";

        $articles = [];
        $errorMessage = null;
        $isException = false;

        try {
            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'User-Agent: NewStation/1.0 (contact: rian.alfazri96@gmail.com)'
                ],
            ]);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                throw new \Exception(curl_error($ch));
            }

            curl_close($ch);

            $data = json_decode($response, true);

            // ERROR RESPONSE DARI API
            if (!isset($data['status']) || $data['status'] !== 'ok') {
                $errorMessage = $data['message'] ?? 'Terjadi kesalahan pada response API';
            } else {
                $articles = $data['articles'] ?? [];
            }

        } catch (\Throwable $e) {
            $isException = true;
            $errorMessage = 'Terjadi kesalahan dalam pengambilan data.';
        }

        $reactionCounts = NewsReaction::find()
        ->select([
            'title',
            'SUM(CASE WHEN reaction = 1 THEN 1 ELSE 0 END) AS likes',
            'SUM(CASE WHEN reaction = -1 THEN 1 ELSE 0 END) AS dislikes',
        ])
        ->groupBy('title')
        ->indexBy('title')
        ->asArray()
        ->all();

        return $this->render('index', [
            'articles' => $articles,
            'category' => $category,
            'errorMessage' => $errorMessage,
            'isException' => $isException,
            'articles' => $articles,
            'reactionCounts' => $reactionCounts,
        ]);
    }


    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(['site/success']);
        }

        return $this->render('login', [
            'model' => $model,
        ]);
    }


    /**
     * Register action.
     *
     * @return Response|string
     */
    public function actionRegister()
    {
        $model = new RegisterForm();

        if ($model->load(Yii::$app->request->post()) && $model->register()) {
            Yii::$app->session->setFlash('success', 'Registrasi berhasil.');
            return $this->redirect(['success']);
        }

        return $this->render('register', [
            'model' => $model,
        ]);
    }

    /**
     * Success action.
     *
     * @return string
     */
    public function actionSuccess()
    {
        return $this->render('success');
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    
    
}
