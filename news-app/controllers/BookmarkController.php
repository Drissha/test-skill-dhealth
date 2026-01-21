<?php

namespace app\controllers;

use Yii;
use app\models\Bookmark;
use yii\web\Controller;
use yii\web\Response;

class BookmarkController extends Controller
{
    public function actionAdd()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $userId = Yii::$app->user->id;
        $title = trim(Yii::$app->request->post('title'));

        if (!$title) {
            return ['success' => false, 'message' => 'Judul tidak valid'];
        }

        if (Bookmark::find()->where([
            'user_id' => $userId,
            'title' => $title
        ])->exists()) {
            return ['success' => false, 'message' => 'Sudah dibookmark'];
        }

        $bookmark = new Bookmark([
            'user_id' => $userId,
            'title' => $title,
            'url' => Yii::$app->request->post('url'),
            'image_url' => Yii::$app->request->post('image'),
            'source' => Yii::$app->request->post('source'),
            'author' => Yii::$app->request->post('author'),
            'description' => Yii::$app->request->post('description'),
            'published_at' => Yii::$app->request->post('publishedAt'),
        ]);

        return $bookmark->save()
            ? ['success' => true]
            : ['success' => false, 'message' => 'Gagal menyimpan'];
    }

    public function actionRemove($id)
    {
        $bookmark = Bookmark::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id
        ]);

        if ($bookmark) {
            $bookmark->delete();
        }

        return $this->redirect(['bookmark/index']);
    }

    public function actionIndex()
    {
        $bookmarks = Bookmark::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'bookmarks' => $bookmarks
        ]);
    }
}
