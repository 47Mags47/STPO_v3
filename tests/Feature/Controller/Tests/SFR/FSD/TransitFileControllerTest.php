<?php

namespace Tests\Feature\Controller\Tests\SFR\FSD;

use App\Http\Controllers\SFR\FSD\TransitFileController;
use App\Models\Base\UploadFile;
use App\Models\SFR\FSD\TransitFile;
use Override;
use Tests\Feature\Controller\Cases\RESTControllerTestCase;


class TransitFileControllerTest extends RESTControllerTestCase
{
    public string $controllerClass = TransitFileController::class;
    public string $modelClass = TransitFile::class;
    public string $route = 'sfr.fsd.transit-files';

    public ?array $pageProps = [
        'index' => 'files',
    ];

    public bool $hasShow = false;
    public bool $hasEdit = false;
    public bool $hasUpdate = false;
    public bool $hasDestroy = false;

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
        return $data;
    }

    #[Override]
    public function modifyCheckData(array $data): array
    {
        // Целевой модели проставляется file_id перемещаемого файла
        $data['file_id'] = $this->emptyFileId;

        return $data;
    }
}
