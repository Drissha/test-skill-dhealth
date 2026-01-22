<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use app\models\Bookmark;

class BookmarkController extends Controller
{

    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            throw new ForbiddenHttpException('Silakan login terlebih dahulu');
        }

        $bookmarks = Bookmark::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'bookmarks' => $bookmarks
        ]);
    }

    public function actionAdd()
    {
        if (Yii::$app->user->isGuest) {
            throw new ForbiddenHttpException('Silakan login terlebih dahulu');
        }

        $request = Yii::$app->request;

        $title = $request->post('title');
        $url   = $request->post('url');
        $image = $request->post('image');
        $author = $request->post('author');
        $publish_at = $request->post('publish_at');
        $source = $request->post('source');

        if (!$title || !$url) {
            Yii::$app->session->setFlash('error', 'Data artikel tidak valid');
            return $this->goBack();
        }

        $exists = Bookmark::find()
            ->where([
                'user_id' => Yii::$app->user->id,
                'title' => $title
            ])->exists();

        if ($exists) {
            Yii::$app->session->setFlash('warning', 'Artikel sudah dibookmark');
            return $this->goBack();
        }

        $bookmark = new Bookmark();
        $bookmark->user_id = Yii::$app->user->id;
        $bookmark->title = $title;
        $bookmark->url = $url;
        $bookmark->image = $image;
        $bookmark->author = $author;
        $bookmark->publish_at = $publish_at;
        $bookmark->source = $source;

        if ($bookmark->save()) {
            Yii::$app->session->setFlash('success', 'Berhasil menambahkan bookmark');
        } else {
            Yii::$app->session->setFlash('error', 'Gagal menyimpan bookmark');
        }

        return $this->goBack();
    }
}
