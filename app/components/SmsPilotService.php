<?php
declare(strict_types=1);

namespace app\components;

use Yii;
use yii\base\Component;
use yii\httpclient\Client;

/**
 * Сервис для отправки SMS через SMSpilot.
 */
class SmsPilotService extends Component
{
    public string $apiKey;
    public string $from;
    public string $baseUrl = 'https://smspilot.ru/api.php';

    public function init(): void
    {
        parent::init();

        if ($this->apiKey === '') {
            $this->apiKey = (string) getenv('SMSPILOT_API_KEY');
        }
        if ($this->from === '') {
            $this->from = (string) getenv('SMSPILOT_FROM');
        }
        $envBaseUrl = getenv('SMSPILOT_BASE_URL');
        if (is_string($envBaseUrl) && $envBaseUrl !== '') {
            $this->baseUrl = $envBaseUrl;
        }
    }

    /**
     * Отправка SMS.
     */
    public function send(string $phone, string $message): bool
    {
        if ($this->apiKey === '' || $phone === '' || $message === '') {
            Yii::error('SmsPilotService: некорректные параметры для отправки SMS.', __METHOD__);
            return false;
        }

        $client = new Client([
            'baseUrl' => $this->baseUrl,
        ]);

        try {
            $response = $client->createRequest()
                ->setMethod('GET')
                ->setData([
                    'send' => urlencode($message),
                    'to' => urlencode($phone),
                    'from' => $this->from,
                    'apikey' => $this->apiKey,
                    'format' => 'json',
                ])
                ->send();

            if (!$response->isOk) {
                Yii::error([
                    'msg' => 'SmsPilotService: HTTP ошибка при отправке SMS.',
                    'status' => $response->statusCode,
                    'content' => $response->content,
                ], __METHOD__);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Yii::error([
                'msg' => 'SmsPilotService: исключение при отправке SMS.',
                'error' => $e->getMessage(),
            ], __METHOD__);

            return false;
        }
    }
}

