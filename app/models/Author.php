<?php
declare(strict_types=1);

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Модель автора.
 *
 * @property int $id
 * @property string $name
 *
 * @property-read Book[] $books
 * @property-read AuthorSubscription[] $subscriptions
 */
class Author extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%author}}';
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    public function getBooks(): ActiveQuery
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->viaTable('{{%book_author}}', ['author_id' => 'id']);
    }

    public function getSubscriptions(): ActiveQuery
    {
        return $this->hasMany(AuthorSubscription::class, ['author_id' => 'id']);
    }

    /**
     * Возвращает ТОП-10 авторов по количеству книг.
     *
     * @param int $limit Количество авторов для возврата
     * @return array Массив с ключами: id, name, book_count
     */
    public static function getTopAuthors(int $limit = 10): array
    {
        return static::getDb()->createCommand(
            'SELECT a.id, a.name, COUNT(ba.book_id) AS book_count
             FROM {{%author}} a
             JOIN {{%book_author}} ba ON ba.author_id = a.id
             GROUP BY a.id, a.name
             ORDER BY book_count DESC
             LIMIT :limit'
        )->bindValue(':limit', $limit)->queryAll();
    }
}

