<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use App\Events\Base\SendChatMessageEvent;
use App\Models\Appeal\Appeal;
use App\Models\Base\Chat;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMessage extends BaseModel
{
    use HasFactory, SoftDeletes;

    ### Настройки
    ##################################################
    protected $table = 'base__chat_messages';

    public static array $columns = [
        'message'   => ['fillable' => true],
        'is_readed' => ['fillable' => true, 'cast' => 'boolean'],
        'is_system' => ['fillable' => true],
        'chat_id'   => ['fillable' => true],
        'sender_id' => ['fillable' => true],
        'context'   => ['cast' => 'json'],
    ];

    public static function booted()
    {
        self::created(function (self $message) {
            broadcast(new SendChatMessageEvent($message))->toOthers();

            $message->chat->notifySubscribers($message->message, [user()->id]);
        });
    }

    public static string|null $storage_file_disk = 'appeals';
    public static string|null $storage_file_path = 'chat';

    public static bool $createInStorage = false;

    private $morphs = [
        'appeal',
    ];

    ### Методы
    ##################################################
    public function entity(): Attribute
    {
        return new Attribute(
            get: function () {
                foreach ($this->morphs as $relation) {
                    if ($this->$relation !== null)
                        return $this->$relation;
                }
            }
        );
    }

    ### Связи
    ##################################################
    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class, 'chat_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ChatMessageAttachment::class, 'message_id');
    }

    // Полиморфные
    public function appeal()
    {
        return $this->hasOneThrough(Appeal::class, Chat::class, 'id', 'chat_id', 'chat_id', 'id');
    }
}
