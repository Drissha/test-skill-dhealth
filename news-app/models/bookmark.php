<?php
namespace app\models;

use yii\db\ActiveRecord;

class Bookmark extends ActiveRecord
{
    public static function tableName()
    {
        return 'bookmarks';
    }

    public function rules()
    {
        return [
            [['user_id', 'title'], 'required'],
            [['user_id'], 'integer'],
            [['title', 'url', 'image_url'], 'string'],
            [['published_at', 'created_at'], 'safe'],
            [['source'], 'string', 'max' => 100],
            [['author'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 200],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }
}


?>