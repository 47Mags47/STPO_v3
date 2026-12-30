<?php

namespace App\Jobs\Buh\Deceased;

use App\Models\Administrate\Template;
use App\Models\Base\File;
use App\Models\Base\Notification;
use App\Models\Base\User;
use App\Models\Buh\Deceased\Report;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use PhpOffice\PhpWord\TemplateProcessor;

class WriteRasporJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Report $report,
        public User $sender,
        public ?bool $notify = true
    ) {
        $this->onQueue('Deceased');
    }

    /**
     * Execute the job.
     */
    public function handle(): ?File
    {
        $template = Template::query()
            ->where('description', 'Распоряжение о назначении выплаты за умершего')
            ->first();

        if ($template === null) {
            if ($this->notify)
                Notification::createInfo('Ошибка при формировании распоряжения: не найден файл шаблона', $this->sender);
            return null;
        }

        // Заполняем переменные
        $recipients         = $this->report->recipients->map(fn($recipient, $index) => [
            'row_number'                => $index + 1,

            'famaly_member_first_name'  => $recipient->famaly_member_first_name,
            'famaly_member_last_name'   => $recipient->famaly_member_last_name,
            'famaly_member_middle_name' => $recipient->famaly_member_middle_name,

            'recipient_last_name'       => $recipient->recipient_last_name,
            'recipient_first_name'      => $recipient->recipient_first_name,
            'recipient_middle_name'     => $recipient->recipient_middle_name,

            'deceased_first_name'       => $recipient->deceased_first_name,
            'deceased_last_name'        => $recipient->deceased_last_name,
            'deceased_middle_name'      => $recipient->deceased_middle_name,

            'summ'                      => $recipient->summ,
            'account' => $recipient->is_recipient
                ? 'Номинальный счет '
                    . $recipient->account
                    . ' '
                    . 'Владелец: '
                    . $recipient->recipient_last_name
                    . ' '
                    . $recipient->recipient_first_name
                    . ' '
                    . $recipient->recipient_middle_name
                : $recipient->account,
        ]);

        $total_summ         = (float) $recipients->sum('summ');
        $total_rub          = (int) floor($total_summ);
        $kopecks            = (int) round(($total_summ - floor($total_summ)) * 100);

        $total_summ_words   = numberToStr($total_rub);

        $rubles_word        = morphStr($total_rub, 'рубль', 'рубля', 'рублей');
        $kopecks_word       = morphStr($kopecks, 'копейка', 'копейки', 'копеек');

        // Создаем итоговый файл
        $resultFile         = File::factory()->create([
            'disk' => 'temp',
            'path' => '',
            'origin_name' => 'Распоряжение.docx'
        ]);

        try {
            // Формирует документ
            $processor = new TemplateProcessor($template->fullPath);

            $processor->setValue('total_summ', $total_rub);
            $processor->setValue('total_summ_words', $total_summ_words);
            $processor->setValue('kopecks', str_pad($kopecks, 2, '0'));
            $processor->setValue('rubles_word', $rubles_word);
            $processor->setValue('kopecks_word', $kopecks_word);

            if ($recipients->isNotEmpty()) {
                $processor->cloneRowAndSetValues('row_number', $recipients->values()->all());
            }

            $processor->saveAs($resultFile->fullPath);
            $resultFile->setStatus('ok');
        } catch (\Throwable $th) {
            if ($this->notify)
                Notification::createInfo('Ошибка при формировании распоряжения: ошибка формирования');
            return null;
        }

        // Отправляем оповещение пользователю
        if ($this->notify)
            Notification::createFileDownload($resultFile, $this->sender);

        return $resultFile;
    }
}
