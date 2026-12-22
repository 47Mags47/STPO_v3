<?php

namespace Database\Seeders\Prod\Administrate;

use App\Models\Administrate\Template;
use App\Models\Base\File;
use App\Models\Base\FileStatus;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    private array $templates = [
        \App\Writers\Payment\DefaultWriter::class => [
            'file' => 'default.xls',
            'description' => 'Файл выгрузки выплаты в банк (универсальный)',
        ],
        \App\Writers\Payment\AlfaBankWriter::class => [
            'file' => 'Raport_AlfaBank.xlsx',
            'description' => 'Файл выгрузки выплаты в банк Альфа-Банк',
        ],
        \App\Writers\Payment\KuzBizBankWriter::class => [
            'file' => 'Raport_KuzBizBank.blade.php',
            'description' => 'Файл выгрузки выплаты в банк Кузбассбизнесбанк',
        ],
        \App\Writers\Payment\LevoberegBankWriter::class => [
            'file' => 'Raport_LevoberegBank.blade.php',
            'description' => 'Файл выгрузки выплаты в банк Левобережный',
        ],
        \App\Writers\Payment\PochtaBankWriter::class => [
            'file' => 'Raport_PochtaBank.blade.php',
            'description' => 'Файл выгрузки выплаты в банк Почта Банк',
        ],
        \App\Writers\Payment\RosselhozWriter::class => [
            'file' => 'Raport_Rosselhoz.blade.php',
            'description' => 'Файл выгрузки выплаты в банк Россельхозбанк',
        ],
        \App\Writers\Payment\SberWriter::class => [
            'file' => 'Raport_Sber.blade.php',
            'description' => 'Файл выгрузки выплаты в банк Сбербанк',
        ],
        \App\Writers\Payment\UralsibWriter::class => [
            'file' => 'Raport_UralSib.blade.php',
            'description' => 'Файл выгрузки выплаты в банк Уралсиб',
        ],
        \App\Writers\Payment\VTBWriter::class => [
            'file' => 'Raport_VTB.blade.php',
            'description' => 'Файл выгрузки выплаты в банк ВТБ',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Payment
        foreach ($this->templates as $writer => $template) {
            if (Template::where('writer', $writer)->exists())
                continue;

            $file = File::create([
                'disk' => Template::$storage_file_disk,
                'path' => Template::$storage_file_path,
                'name' => $template['file'],
                'origin_name' => $template['file'],
                'status_id' => FileStatus::byCode('ok')->id,
            ]);

            Template::create([
                'description' => $template['description'],
                'writer' => $writer,
                'file_id' => $file->id,
            ]);
        }

        // Deceased
        File::createAndLinkToChild(Template::class, [
            'disk' => 'templates',
            'path' => 'buh/deceased',
            'name' => 'raspor.docx',
            'origin_name' => 'raspor.docx',

            'description' => 'Распоряжение о назначении выплаты за умершего',
            'writer' => null,
        ]);

        File::createAndLinkToChild(Template::class, [
            'disk' => 'templates',
            'path' => 'buh/deceased',
            'name' => 'list.xlsx',
            'origin_name' => 'list.xlsx',

            'description' => 'Список на перечисление АСП за умершего',
            'writer' => null,
        ]);
    }
}
