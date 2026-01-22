<?php

namespace app\models;

use yii\db\ActiveRecord;

class NewsReaction extends ActiveRecord
{
    public static function tableName()
    {
        return 'news_reactions';
    }

    public function rules()
    {
        return [
            [['user_id', 'title', 'reaction'], 'required'],
            [['user_id', 'reaction'], 'integer'],
            [['title', 'url', 'image'], 'string'],
            ['reaction', 'in', 'range' => [1, -1]],
            [['published_at', 'created_at'], 'safe'],
            [['source'], 'string', 'max' => 100],
            [['author'], 'string', 'max' => 100],
        ];
    }
}
