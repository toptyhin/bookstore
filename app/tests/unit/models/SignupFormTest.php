<?php
declare(strict_types=1);

namespace tests\unit\models;

use app\models\SignupForm;

class SignupFormTest extends \Codeception\Test\Unit
{
    public function testPasswordRepeatValidation(): void
    {
        $model = new SignupForm();
        $model->username = 'tester';
        $model->password = 'secret123';
        $model->passwordRepeat = 'different';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('passwordRepeat', $model->getErrors());
    }
}

