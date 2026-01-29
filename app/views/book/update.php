<?php
declare(strict_types=1);

use app\models\Author;
use app\models\Book;
use app\models\BookForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var BookForm $model
 * @var Author[] $authors
 * @var Book $book
 */

$this->title = 'Редактировать книгу: ' . $book->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $book->title, 'url' => ['view', 'id' => $book->id]];
$this->params['breadcrumbs'][] = 'Редактировать';
?>
<div class="book-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
    ]) ?>
</div>

