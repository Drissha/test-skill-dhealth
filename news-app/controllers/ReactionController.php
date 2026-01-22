<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use app\models\NewsReaction;

class ReactionController extends Controller
{

    public function actionIndex()
    {
        return $this->redirect(['like']);
    }

    public function actionVote()
    {
        if (Yii::$app->user->isGuest) {
            throw new \yii\web\ForbiddenHttpException('Silakan login terlebih dahulu');
        }

        $title = Yii::$app->request->post('title');
        $reactionValue = (int) Yii::$app->request->post('reaction');
        $image = Yii::$app->request->post('image');
        $author = Yii::$app->request->post('author');
        // $url = Yii::$app->request->post('url');
        $publishedAt = Yii::$app->request->post('published_at');
        $source = Yii::$app->request->post('source');

        if (!$title || !in_array($reactionValue, [1, -1], true)) {
            Yii::$app->session->setFlash('error', 'Data reaksi tidak valid');
            return $this->goBack();
        }

        // CARI REAKSI SEBELUMNYA
        $reaction = NewsReaction::findOne([
            'user_id' => Yii::$app->user->id,
            'title'   => $title,
        ]);

        if ($reaction === null) {
            // INSERT
            $reaction = new NewsReaction();
            $reaction->user_id = Yii::$app->user->id;
            $reaction->title   = $title;
            $image && $reaction->image = $image;
            $author && $reaction->author = $author;
            // $url && $reaction->url = $url;
            $publishedAt && $reaction->published_at = $publishedAt;
            $source && $reaction->source = $source;
        }

        // UPDATE / SET REACTION
        $reaction->reaction = $reactionValue;
        $reaction->save(false);

        return $this->goBack();
    }

    public function actionLiked()
    {
        if (Yii::$app->user->isGuest) {
            throw new \yii\web\ForbiddenHttpException('Silakan login terlebih dahulu');
        }

        $likedNews = NewsReaction::find()
            ->where([
                'user_id' => Yii::$app->user->id,
                'reaction' => 1
            ])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $this->render('liked', [
            'likedNews' => $likedNews
        ]);
    }


}
