<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Author;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class ReportController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['top-authors'],
                'rules' => [
                    [
                        'actions' => ['top-authors'],
                        'allow' => true,
                        'roles' => ['@', '?'],
                    ],
                ],
            ],
        ];
    }

    public function actionTopAuthors(): string
    {
        $rows = Author::getTopAuthors(10);

        return $this->render('top-authors', [
            'rows' => $rows,
        ]);
    }
}

