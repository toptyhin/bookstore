<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Author;
use app\models\Book;
use app\models\BookForm;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class BookController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'actions' => ['index', 'view'],
                        'allow' => true,
                        'roles' => ['?', '@'],
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Book::find()->with('authors'),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate(): Response|string
    {
        $form = new BookForm();
        $authors = Author::find()->orderBy(['name' => SORT_ASC])->all();

        if (Yii::$app->request->isPost && $form->load(Yii::$app->request->post())) {
            $book = $form->save();
            if ($book !== null) {
                return $this->redirect(['view', 'id' => $book->id]);
            }
        }

        return $this->render('create', [
            'model' => $form,
            'authors' => $authors,
        ]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $book = $this->findModel($id);
        $form = new BookForm();
        $form->loadFromBook($book);
        $authors = Author::find()->orderBy(['name' => SORT_ASC])->all();

        if (Yii::$app->request->isPost && $form->load(Yii::$app->request->post())) {
            $updated = $form->save();
            if ($updated !== null) {
                return $this->redirect(['view', 'id' => $updated->id]);
            }
        }

        return $this->render('update', [
            'model' => $form,
            'authors' => $authors,
            'book' => $book,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Book
    {
        $model = Book::find()->with('authors')->where(['id' => $id])->one();
        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        return $model;
    }
}

