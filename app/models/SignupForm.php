<?php
declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Форма регистрации пользователя.
 */
class SignupForm extends Model
{
    public string $username = '';
    public string $password = '';
    public string $passwordRepeat = '';
    public ?string $email = null;

    public function rules(): array
    {
        return [
            [['username', 'password', 'passwordRepeat'], 'required'],
            [['username', 'email'], 'trim'],
            [['username'], 'string', 'min' => 3, 'max' => 255],
            [['password', 'passwordRepeat'], 'string', 'min' => 6],
            ['passwordRepeat', 'compare', 'compareAttribute' => 'password'],
            ['email', 'email'],
            ['email', 'default', 'value' => null],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Это имя уже занято.'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже используется.', 'when' => static function (self $model): bool {
                return $model->email !== null && $model->email !== '';
            }],
        ];
    }

    /**
     * Регистрирует нового пользователя.
     */
    public function signup(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->status = User::STATUS_ACTIVE;
        $user->setPassword($this->password);
        $user->generateAuthKey();

        if (!$user->save()) {
            Yii::error([
                'msg' => 'Не удалось сохранить пользователя при регистрации.',
                'errors' => $user->errors,
            ], __METHOD__);

            return null;
        }

        return $user;
    }
}

