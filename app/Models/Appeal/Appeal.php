<?php

namespace App\Models\Appeal;

use App\Classes\BaseModel;
use App\Events\Appeal\AppealCreated;
use App\Events\Appeal\StatusChanged;
use App\Models\Base\Chat;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appeal extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'appeal__appeals';

    protected $fillable = [
        'comment',
        'chat_id',
        'sender_id',
        'worker_id',
        'status_id',
        'theme_id',
    ];

    public static array $searcheableColumns = [
        'id',
        'comment',
    ];

    public static array $filterableColumns = [
        'created_at',
        'sender_id',
        'theme_id',
        'status_id',
    ];

    public static array $filterOperators = [
        'created_at' => 'between',
        'sender_id' => 'in',
        'theme_id' => 'in',
        'status_id' => 'in',
    ];

    public static array $sortableColumns = [
        'id',
        'created_at',
        'theme.name',
        'status.name',
    ];

    public static function booted()
    {
        self::created(function (self $appeal) {
            broadcast(new AppealCreated($appeal))->toOthers();
        });

        self::updated(function (self $appeal) {
            if ($appeal->isDirty('status_id')) {
                broadcast(new StatusChanged($appeal))->toOthers();
            }
        });
    }

    ### SCOPES
    ##################################################
    public function scopeHasPermission(Builder $builder)
    {
        return $builder
            ->whereKey(null)
            ->orWhere(function ($query) {
                $query
                    ->where('sender_id', user()->id)
                    ->orWhere('worker_id', user()->id);

                if (user()->hasPermission('appeal_work'))
                    $query->orWhereNot('sender_id', user()->id);
            });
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

    public function worker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class, 'theme_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
