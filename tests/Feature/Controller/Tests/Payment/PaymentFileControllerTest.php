<?php

namespace Tests\Feature\Controller\Tests\Payment;

use App\Http\Controllers\Payment\PaymentFileController;
use App\Models\Payment\PaymentFile;
use Tests\Feature\Controller\Cases\RESTControllerTestCase;
use App\Models\Base\UploadFile;
use Override;

class PaymentFileControllerTest extends RESTControllerTestCase
{
    public string $controllerClass = PaymentFileController::class;
    public string $modelClass = PaymentFile::class;
    public string $route = 'payment.payment-files';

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
        return $data;
    }

    #[Override]
    public function modifyCheckData(array $data): array
    {
        unset($data['file_ids']);

        // Целевой модели проставляется file_id перемещаемого файла
        $data['file_id'] = $this->emptyFileId;

        return $data;
    }
}
