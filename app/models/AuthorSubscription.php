<?php
declare(strict_types=1);

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Модель подписки на автора.
 *
 * @property int $id
 * @property int $author_id
 * @property string $phone_number
 *
 * @property-read Author $author
 */
class AuthorSubscription extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%author_subscription}}';
    }

    public function rules(): array
    {
        return [
            [['author_id', 'phone_number'], 'required'],
            [['author_id'], 'integer'],
            [['phone_number'], 'string', 'max' => 16],
            [
                ['author_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Author::class,
                'targetAttribute' => ['author_id' => 'id'],
            ],
            [
                ['phone_number'],
                'match',
                'pattern' => '/^\+?[0-9\-\s]{7,20}$/',
                'message' => 'Введите корректный номер телефона.',
            ],
        ];
    }

    /**
     * Нормализует номер телефона перед сохранением.
     */
    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            $phone = trim($this->phone_number);
            
            $phone = preg_replace('/[\s\-]/', '', $phone);
            
            // Если номер уже в международном формате с +, оставляем как есть
            if (str_starts_with($phone, '+')) {
                $this->phone_number = $phone;
                return true;
            }
            
            // Обрабатываем российские номера
            if (str_starts_with($phone, '8') && strlen($phone) === 11 && preg_match('/^\d{11}$/', $phone)) {
                $this->phone_number = '+7' . substr($phone, 1);
                return true;
            }
            
            if (str_starts_with($phone, '7') && strlen($phone) === 11 && preg_match('/^\d{11}$/', $phone)) {
                $this->phone_number = '+' . $phone;
                return true;
            }
            
            if (strlen($phone) === 10 && preg_match('/^\d{10}$/', $phone)) {
                $this->phone_number = '+7' . $phone;
                return true;
            }
            
            // Для других форматов оставляем как есть (может быть международный номер)
            $this->phone_number = $phone;
            
            return true;
        }
        
        return false;
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
}

