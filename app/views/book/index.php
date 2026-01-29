<?php
declare(strict_types=1);

use app\models\Book;
use yii\data\ActiveDataProvider;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var ActiveDataProvider $dataProvider
 */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Создать книгу', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'title',
            'year',
            'isbn',
            [
                'label' => 'Авторы',
                'value' => static function (Book $model): string {
                    return implode(', ', array_map(
                        static fn($author) => $author->name,
                        $model->authors
                    ));
                },
            ],
            [
                'class' => ActionColumn::class,
                'controller' => 'book',
            ],
        ],
    ]) ?>
</div>

