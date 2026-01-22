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
            [['title'], 'string'],
            ['reaction', 'in', 'range' => [1, -1]],
        ];
    }
}
