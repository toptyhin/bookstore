<?php
declare(strict_types=1);

use app\models\Author;
use app\models\AuthorSubscription;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var AuthorSubscription $model
 * @var Author[] $authors
 */

$this->title = 'Подписка на автора';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-subscription-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Выберите автора и укажите номер телефона для получения SMS об их новых книгах.</p>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'author_id')->dropDownList(
        ArrayHelper::map($authors, 'id', 'name'),
        ['prompt' => 'Выберите автора']
    ) ?>

    <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

