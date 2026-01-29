<?php
declare(strict_types=1);

use app\models\AuthorSubscription;
use yii\data\ActiveDataProvider;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var ActiveDataProvider $dataProvider
 */

$this->title = 'Подписки на авторов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-subscription-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'label' => 'Автор',
                'value' => static function (AuthorSubscription $model): string {
                    return $model->author->name ?? '';
                },
            ],
            'phone_number',
            [
                'class' => ActionColumn::class,
                'controller' => 'author-subscription',
                'template' => '{delete}',
            ],
        ],
    ]) ?>
</div>

