<?php

namespace App\Models\Base;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatMessageAttachment extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'base__chat_attachments';

    public static array $columns = [
        'is_image'   => ['fillable' => true],
        'message_id' => ['fillable' => true],
        'file_id'    => ['fillable' => true],
    ];
}
