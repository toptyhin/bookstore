<?php
declare(strict_types=1);

namespace tests\unit\models;

use app\models\User;

class UserTest extends \Codeception\Test\Unit
{
    public function testSetPasswordAndValidate(): void
    {
        $user = new User();
        $user->username = 'tester';
        $user->setPassword('secret123');
        $user->generateAuthKey();

        $this->assertNotEmpty($user->password_hash);
        $this->assertNotEmpty($user->auth_key);

        $this->assertTrue($user->validatePassword('secret123'));
        $this->assertFalse($user->validatePassword('wrong'));
    }
}
