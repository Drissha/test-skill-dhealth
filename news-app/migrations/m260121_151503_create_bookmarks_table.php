<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%bookmarks}}`.
 */
class m260121_151503_create_bookmarks_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%bookmarks}}', [
            'id' => $this->primaryKey(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%bookmarks}}');
    }
}
