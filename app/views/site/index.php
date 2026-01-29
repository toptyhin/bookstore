<?php
declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\models\Book[] $books */

use app\widgets\BookList;

$this->title = 'Каталог книг';
?>
<div class="site-index">
    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Добро пожаловать!</h1>
        <p class="lead">Каталог книг</p>
    </div>

    <div class="body-content">
        <?= BookList::widget([
            'books' => $books,
            'title' => 'Последние книги',
            'columns' => 3,
            'limit' => 6,
        ]) ?>
    </div>
</div>
