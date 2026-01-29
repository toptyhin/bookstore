<?php
declare(strict_types=1);

use app\models\Author;
use app\models\BookForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var BookForm $model
 * @var Author[] $authors
 */

$this->title = 'Создать книгу';
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
    ]) ?>
</div>

