<?php
declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\db\Exception;
use yii\db\Transaction;
use yii\web\UploadedFile;

/**
 * Форма для создания/редактирования книги с обложкой и авторами.
 */
class BookForm extends Model
{
    public ?int $id = null;
    public string $title = '';
    public ?int $year = null;
    public ?string $description = null;
    public ?string $isbn = null;
    /** @var UploadedFile|null */
    public ?UploadedFile $photoFile = null;
    /** @var int[] */
    public array $authorIds = [];

    private ?Book $book = null;

    public function rules(): array
    {
        return [
            [['title', 'year'], 'required'],
            [['year'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 13],
            ['isbn', 'default', 'value' => null],
            [
                'photoFile',
                'file',
                'extensions' => ['png', 'jpg', 'jpeg', 'webp'],
                'checkExtensionByMimeType' => true,
                'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                'maxSize' => 2 * 1024 * 1024,
                'skipOnEmpty' => true,
            ],
            ['authorIds', 'each', 'rule' => ['integer']],
        ];
    }

    /**
     * Исключаем photoFile из безопасных атрибутов, так как файлы загружаются через UploadedFile::getInstance().
     */
    public function safeAttributes(): array
    {
        $attributes = parent::safeAttributes();
        return array_values(array_filter($attributes, static fn(string $attr): bool => $attr !== 'photoFile'));
    }

    /**
     * Переопределяем setAttribute() для правильной обработки authorIds как массива.
     */
    public function setAttribute($name, $value): void
    {
        if ($name === 'authorIds') {
            if (!is_array($value)) {
                if ($value === null || $value === '') {
                    $value = [];
                } else {
                    $value = [(int) $value];
                }
            }
        }
        
        parent::setAttribute($name, $value);
    }

    public function loadFromBook(Book $book): void
    {
        $this->book = $book;
        $this->id = (int) $book->id;
        $this->title = $book->title;
        $this->year = (int) $book->year;
        $this->description = $book->description;
        $this->isbn = $book->isbn;
        $this->authorIds = array_map(
            static fn(Author $author): int => (int) $author->id,
            $book->authors
        );
    }

    /**
     * Создает или обновляет книгу и отправляет SMS подписчикам.
     */
    public function save(): ?Book
    {
        if (!$this->validate()) {
            return null;
        }

        $this->photoFile = UploadedFile::getInstance($this, 'photoFile');

        if ($this->book === null) {
            $book = new Book();
        } else {
            $book = $this->book;
        }

        $book->title = $this->title;
        $book->year = (int) $this->year;
        $book->description = $this->description;
        $book->isbn = $this->isbn;

        $transaction = Book::getDb()->beginTransaction(Transaction::SERIALIZABLE);

        try {
            if (!$book->save()) {
                $this->addErrors($book->errors);
                $transaction->rollBack();
                return null;
            }

            if ($this->photoFile !== null) {
                $path = $this->savePhotoFile($this->photoFile);
                if ($path === null) {
                    $transaction->rollBack();
                    return null;
                }

                $book->photo_cover = $path;
                if (!$book->save(false, ['photo_cover'])) {
                    $this->addErrors($book->errors);
                    $transaction->rollBack();
                    return null;
                }
            }

            // обновление связей book_author
            BookAuthor::deleteAll(['book_id' => $book->id]);
            if (!empty($this->authorIds)) {
                foreach ($this->authorIds as $authorId) {
                    $link = new BookAuthor();
                    $link->book_id = (int) $book->id;
                    $link->author_id = (int) $authorId;
                    if (!$link->save()) {
                        $this->addErrors($link->errors);
                        $transaction->rollBack();
                        return null;
                    }
                }
            }

            $transaction->commit();

            $this->notifySubscribers($book);

            return $book;
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::error([
                'msg' => 'Ошибка при сохранении книги.',
                'error' => $e->getMessage(),
            ], __METHOD__);

            return null;
        }
    }

    /**
     * Сохраняет файл обложки в @webroot/uploads с мерами безопасности.
     */
    private function savePhotoFile(UploadedFile $file): ?string
    {
        $uploadDir = Yii::getAlias('@webroot/uploads');
        
        if (!is_dir($uploadDir)) {
            $parentDir = dirname($uploadDir);
            if (!is_dir($parentDir) || !is_writable($parentDir)) {
                Yii::error([
                    'msg' => 'Родительский каталог не существует или недоступен для записи.',
                    'uploadDir' => $uploadDir,
                    'parentDir' => $parentDir,
                    'parentExists' => is_dir($parentDir),
                    'parentWritable' => is_writable($parentDir),
                ], __METHOD__);
                $this->addError('photoFile', 'Не удалось создать каталог для загрузки файлов. Проверьте права доступа к каталогу web.');
                return null;
            }
            
            if (!@mkdir($uploadDir, 0755, true)) {
                $error = error_get_last();
                Yii::error([
                    'msg' => 'Не удалось создать каталог для загрузки файлов.',
                    'uploadDir' => $uploadDir,
                    'error' => $error['message'] ?? 'Unknown error',
                ], __METHOD__);
                $this->addError('photoFile', 'Не удалось создать каталог для загрузки файлов. Проверьте права доступа.');
                return null;
            }
        }
        
        if (!is_writable($uploadDir)) {
            Yii::error([
                'msg' => 'Каталог для загрузки файлов недоступен для записи.',
                'uploadDir' => $uploadDir,
            ], __METHOD__);
            $this->addError('photoFile', 'Каталог для загрузки файлов недоступен для записи. Проверьте права доступа.');
            return null;
        }

        $tmpPath = $uploadDir . DIRECTORY_SEPARATOR . 'tmp_' . Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        if (!$file->saveAs($tmpPath, false)) {
            $this->addError('photoFile', 'Не удалось сохранить файл обложки.');
            return null;
        }

        $imageInfo = getimagesize($tmpPath);
        if ($imageInfo === false) {
            @unlink($tmpPath);
            $this->addError('photoFile', 'Файл не является корректным изображением.');
            return null;
        }

        $filename = Yii::$app->security->generateRandomString(32) . '.jpg';
        $finalPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

        $imageData = file_get_contents($tmpPath);
        if ($imageData === false) {
            @unlink($tmpPath);
            $this->addError('photoFile', 'Не удалось прочитать файл изображения.');
            return null;
        }
        // Валидация изображения
        $src = imagecreatefromstring($imageData);
        if ($src === false) {
            @unlink($tmpPath);
            $this->addError('photoFile', 'Не удалось обработать изображение.');
            return null;
        }

        if (!imagejpeg($src, $finalPath, 90)) {
            imagedestroy($src);
            @unlink($tmpPath);
            $this->addError('photoFile', 'Не удалось сохранить изображение.');
            return null;
        }

        imagedestroy($src);
        @unlink($tmpPath);

        return '/uploads/' . $filename;
    }

    /**
     * Уведомляет подписчиков авторов книги о новой книге.
     */
    private function notifySubscribers(Book $book): void
    {
        $authors = $book->authors;

        foreach ($authors as $author) {
            foreach ($author->subscriptions as $subscription) {
                $message = sprintf(
                    'Новая книга "%s" автора %s.',
                    $book->title,
                    $author->name
                );

                /** @var \app\components\SmsPilotService $sms */
                $sms = Yii::$app->sms;
                $sms->send($subscription->phone_number, $message);
            }
        }
    }
}

