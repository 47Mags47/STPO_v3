<?php

namespace Tests\Feature\Controller\Tests\SFR\FSD;

use App\Http\Controllers\SFR\FSD\PaymentFileController;
use App\Models\Base\UploadFile;
use App\Models\SFR\FSD\PaymentFile;
use Illuminate\Support\Carbon;
use Override;
use Tests\Feature\Controller\Cases\RESTControllerTestCase;


class PaymentFileControllerTest extends RESTControllerTestCase
{
    public string $controllerClass = PaymentFileController::class;
    public string $modelClass = PaymentFile::class;
    public string $route = 'sfr.fsd.payment-files';

    public ?array $pageProps = [
        'index' => 'files',
    ];

    public bool $hasShow = false;
    public bool $hasEdit = false;
    public bool $hasUpdate = false;

    /**
     * file_id (File) пустого файла, который проставится целевой модели
     */
    protected ?int $emptyFileId = null;

    #[Override]
    public function modifySendData(array $data): array
    {
        $uploadFile = UploadFile::emptyFile();
        $this->emptyFileId = $uploadFile->file_id;

        $data['file_id'] = $uploadFile->id;
        $data['file_ids'] = [$data['file_id']];
        // Запрос ожидает in_date в формате Y-m
        $data['in_date'] = now()->format('Y-m');
        return $data;
    }

    #[Override]
    public function modifyCheckData(array $data): array
    {
        unset($data['file_ids']);

        // Целевой модели проставляется file_id перемещаемого файла
        $data['file_id'] = $this->emptyFileId;

        // Модель нормализует in_date к началу месяца
        $data['in_date'] = Carbon::make($data['in_date'])->startOfMonth()->format('Y-m-d');

        return $data;
    }
}
