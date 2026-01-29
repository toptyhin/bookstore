<?php
declare(strict_types=1);

namespace app\widgets;

use app\models\Book;
use yii\base\Widget;
use yii\helpers\Html;

/**
 * Виджет для отображения списка книг с обложками.
 */
class BookList extends Widget
{
    /**
     * @var Book[] Массив книг для отображения
     */
    public array $books = [];

    /**
     * @var int Количество книг в строке (для Bootstrap grid)
     */
    public int $columns = 3;

    /**
     * @var int Максимальное количество книг для отображения (0 = все)
     */
    public int $limit = 0;

    /**
     * @var string Заголовок виджета
     */
    public string $title = 'Книги';

    public function init(): void
    {
        parent::init();

        if ($this->limit > 0 && count($this->books) > $this->limit) {
            $this->books = array_slice($this->books, 0, $this->limit);
        }
    }

    public function run(): string
    {
        if (empty($this->books)) {
            return '<p>Книги не найдены.</p>';
        }

        $colClass = 'col-lg-' . (12 / $this->columns) . ' col-md-6 col-sm-12 mb-4';

        $html = '<div class="book-list-widget">';
        
        if ($this->title !== '') {
            $html .= '<h2>' . Html::encode($this->title) . '</h2>';
        }

        $html .= '<div class="row">';

        foreach ($this->books as $book) {
            $html .= $this->renderBook($book, $colClass);
        }

        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Рендерит одну книгу.
     */
    private function renderBook(Book $book, string $colClass): string
    {
        $html = '<div class="' . $colClass . '">';
        $html .= '<div class="card h-100">';

        // Обложка книги
        if ($book->photo_cover) {
            $html .= Html::a(
                Html::img($book->photo_cover, [
                    'class' => 'card-img-top',
                    'alt' => Html::encode($book->title),
                    'style' => 'height: 300px; object-fit: cover;',
                ]),
                ['/book/view', 'id' => $book->id],
                ['class' => 'text-decoration-none']
            );
        } else {
            $html .= '<div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 300px;">';
            $html .= '<span class="text-muted">Нет обложки</span>';
            $html .= '</div>';
        }

        $html .= '<div class="card-body d-flex flex-column">';
        $html .= '<h5 class="card-title">' . Html::a(
            Html::encode($book->title),
            ['/book/view', 'id' => $book->id],
            ['class' => 'text-decoration-none']
        ) . '</h5>';

        // Авторы
        $authors = $book->authors;
        if (!empty($authors)) {
            $authorNames = array_map(
                static fn($author) => Html::encode($author->name),
                $authors
            );
            $html .= '<p class="card-text text-muted"><small>Автор: ' . implode(', ', $authorNames) . '</small></p>';
        }

        // Год издания
        $html .= '<p class="card-text"><small class="text-muted">Год: ' . Html::encode((string)$book->year) . '</small></p>';

        // Описание (если есть)
        if ($book->description) {
            $description = mb_substr($book->description, 0, 100);
            if (mb_strlen($book->description) > 100) {
                $description .= '...';
            }
            $html .= '<p class="card-text flex-grow-1">' . Html::encode($description) . '</p>';
        }

        $html .= '<div class="mt-auto">';
        $html .= Html::a(
            'Подробнее',
            ['/book/view', 'id' => $book->id],
            ['class' => 'btn btn-primary btn-sm']
        );
        $html .= '</div>';

        $html .= '</div>'; // card-body
        $html .= '</div>'; // card
        $html .= '</div>'; // col

        return $html;
    }
}
