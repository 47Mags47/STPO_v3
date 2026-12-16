<?php

namespace Tests\Feature\Controller\Tests\SFR\FSD;

use App\Http\Controllers\SFR\FSD\SFRFileController;
use App\Models\Base\UploadFile;
use App\Models\SFR\FSD\SFRFile;
use Illuminate\Support\Carbon;
use Override;
use Tests\Feature\Controller\Cases\RESTControllerTestCase;


class SFRFileControllerTest extends RESTControllerTestCase
{
    public string $controllerClass = SFRFileController::class;
    public string $modelClass = SFRFile::class;
    public string $route = 'sfr.fsd.sfr-files';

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
        // Запрос ожидает in_date в формате Y-m
        $data['in_date'] = now()->format('Y-m');
        return $data;
    }

    #[Override]
    public function modifyCheckData(array $data): array
    {
        // Целевой модели проставляется file_id перемещаемого файла
        $data['file_id'] = $this->emptyFileId;

        // Модель нормализует in_date к началу месяца
        $inDate = Carbon::make($data['in_date']);
        $data['in_date'] = $inDate->copy()->startOfMonth()->format('Y-m-d');

        // ReadSFRFileJob вычисляет период по in_date
        $data['date_start'] = $inDate->copy()->startOfMonth()->format('Y-m-d H:i:s');
        $data['date_end'] = $inDate->copy()->endOfMonth()->format('Y-m-d H:i:s');

        return $data;
    }
}
