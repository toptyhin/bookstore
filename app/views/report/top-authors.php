<?php
declare(strict_types=1);

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var array[] $rows
 */

$this->title = 'ТОП-10 авторов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-top-authors">
    <h1><?= Html::encode($this->title) ?></h1>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Автор</th>
            <th>Количество книг</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= Html::encode($row['name']) ?></td>
                <td><?= (int) $row['book_count'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

