<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use App\Models\Administrate\Division;
use App\Traits\Permissions;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends BaseModel implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract, MustVerifyEmailContract
{
    use Authenticatable;
    use Authorizable;
    use CanResetPassword;
    use MustVerifyEmail;

    use HasFactory;
    use Permissions;

    use Notifiable;

    use SoftDeletes;
    ### Настройки
    ##################################################
    protected $table = 'base__users';

    public static array $columns = [
        'id'      => ['fillable' => true, 'sortable' => true ],
        'first_name'  => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
        ],
        'last_name'   => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
        ],
        'middle_name' => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
        ],
        'full_name'   => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
        ],
        'phone'       => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
        ],
        'phone_dob'   => [
            'fillable'   => true,
            'sortable'   => false,
            'searchable' => false,
        ],
        'login'       => [
            'fillable'   => true,
            'sortable'   => false,
            'searchable' => false,
        ],
        'email'       => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
        ],
        'avatar_id'   => [
            'fillable'   => true,
            'sortable'   => false,
            'searchable' => false,
        ],
        'password'    => [
            'fillable'   => true,
            'sortable'   => false,
            'searchable' => false,
            'hidden'     => true,
            'cast'       => 'hashed'
        ],
        'password_expired' => [
            'fillable'   => false,
            'sortable'   => false,
            'searchable' => false,
            'hidden'     => true,
            'cast'       => 'boolean'
        ],
        'remember_token' => [
            'fillable'      => false,
            'sortable'      => false,
            'searchable'    => false,
            'hidden'        => true
        ],
        'email_verified_at' => [
            'fillable'   => false,
            'sortable'   => false,
            'searchable' => false,
            'hidden'     => true,
            'cast'       => 'datetime'
        ],

        'division_id' => [
            'filterable'    => true,
        ]
    ];

    public function sendEmailVerificationNotification()
    {
        // Генерируем стандартную ссылку верификации
        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $this->getKey(), 'hash' => sha1($this->getEmailForVerification())]
        );

        // Отправляем кастомное уведомление
        $this->notify(new CustomVerifyEmail($url));
    }

    ### Методы
    ##################################################
    // HACK Переписать на аттрибут division/currentDivision
    public function getCurrentDivision(): Division|null
    {
        return session()->get('current_division_id') !== null
            ? $this->divisions()->where('division_id', (int) session()->get('current_division_id'))->get()->first()
            : null;
    }

    ### Связи
    ##################################################
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'recipient_id')->orderBy('created_at');
    }

    public function divisions(): BelongsToMany
    {
        return $this->belongsToMany(Division::class, 'base__user_pivot_division', 'user_id', 'division_id');
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(File::class, 'avatar_id');
    }
}
