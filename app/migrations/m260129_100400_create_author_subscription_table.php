<?php
declare(strict_types=1);

use yii\db\Migration;

class m260129_100400_create_author_subscription_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%author_subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone_number' => $this->string()->notNull(),
        ]);

        $this->createIndex(
            'idx-author_subscription-author_id',
            '{{%author_subscription}}',
            'author_id'
        );

        $this->addForeignKey(
            'fk-author_subscription-author_id',
            '{{%author_subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-author_subscription-author_id', '{{%author_subscription}}');
        $this->dropIndex('idx-author_subscription-author_id', '{{%author_subscription}}');
        $this->dropTable('{{%author_subscription}}');
    }
}

