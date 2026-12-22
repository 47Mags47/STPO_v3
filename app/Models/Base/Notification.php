<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use App\Classes\FileModel;
use App\Events\Base\SendNotificationEvent;
use App\Models\Base\NotificationType;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'base__notifications';

    protected $fillable = [
        'message',
        'context',
        'is_readed',
        'recipient_id',
        'sender_id',
        'type_id',
    ];

    protected $casts = [
        'context'   => 'array',
        'is_readed' => 'boolean',
        'is_system' => 'boolean',
    ];

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     */
    public static function booted()
    {
        self::created(function ($model) {
            broadcast(new SendNotificationEvent($model))->toOthers();
        });
    }

    ### Методы
    ##################################################
    public static function createFileDownload(File|FileModel $fileModel, ?User $recipient = null): self
    {
        return self::factory()->create([
            'recipient_id' => $recipient ?? user()->id,
            'type_id'      => NotificationType::byCode('file')->id,
            'message'      => '',
            'is_readed'    => false,
            'context'      => [
                'file_id'   => $fileModel instanceof File ? $fileModel->id : $fileModel->file->id,
                'file_name' => $fileModel instanceof File ? $fileModel->origin_name : $fileModel->file->origin_name,
            ],
        ]);
    }

    public static function createInfo(string $message, ?User $recipient = null): self
    {
        return self::factory()->create([
            'recipient_id' => $recipient ?? user()->id,
            'type_id'      => NotificationType::byCode('info')->id,
            'message'      => $message,
            'is_readed'    => false,
        ]);
    }

    ### Связи
    ##################################################
    public function type()
    {
        return $this->belongsTo(NotificationType::class);
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
