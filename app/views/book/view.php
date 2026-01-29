<?php
declare(strict_types=1);

use app\models\Book;
use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var Book $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            'isbn',
            'description:ntext',
            [
                'label' => 'Авторы',
                'value' => implode(', ', array_map(
                    static fn($author) => $author->name,
                    $model->authors
                )),
            ],
            [
                'label' => 'Обложка',
                'format' => 'raw',
                'value' => $model->photo_cover
                    ? Html::img($model->photo_cover, ['style' => 'max-width:200px;'])
                    : '(нет)',
            ],
        ],
    ]) ?>
</div>

