<?php
declare(strict_types=1);

use yii\db\Migration;

class m260129_100200_create_book_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year' => $this->smallInteger()->notNull(),
            'description' => $this->text(),
            'isbn' => $this->string(13)->unique(),
            'photo_cover' => $this->string(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%book}}');
    }
}

