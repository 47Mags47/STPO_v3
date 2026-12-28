<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Base\ChatMessage;
use App\Models\Appeal\Appeal;
use Exception;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chat extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'base__chats';

    public const CHATABLE_TYPES = [
        \App\Models\Appeal\Appeal::class,
    ];

    ### Методы
    ##################################################
    public function notifySubscribers(string $message, ?array $excludeUserIds = []): void
    {
        $targetURL = '';
        $related = $this->getRelated();

        if($related === null)
            throw new Exception("Не удалось получить связь чата");

        if($related instanceof Appeal)
            $targetURL = route('appeal.appeals.show', ['appeal' => $related->id]);

        $this->subscribers
            ->when(
                count($excludeUserIds) > 0,
                fn($subscribers) => $subscribers->reject(fn($subscriber) => in_array($subscriber->id, $excludeUserIds))
            )
            ->each(fn($subscriber) => Notification::factory()->create([
                'recipient_id' => $subscriber->id,
                'message'      => $message,

                'type_id'      => NotificationType::byCode('message'),
                'context'      => [
                    'chat_id' => $this->id,
                    'target_url' => $targetURL
                ],
            ]));
    }

    public function postSystemMessage(string $message)
    {
        ChatMessage::factory()->create([
            'message' => $message,
            'sender_id' => null,
            'is_system' => true,
            'chat_id' => $this->id,
        ]);
    }

    public function getRelated(): ?BaseModel
    {
        if($this->appeal !== null)
            return $this->appeal;

        return null;
    }

    ### Связи
    ##################################################
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'chat_id');
    }

    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'base__chat_subscribers', 'chat_id', 'user_id');
    }

    public function appeal(): HasOne
    {
        return $this->hasOne(Appeal::class, 'chat_id');
    }
}
