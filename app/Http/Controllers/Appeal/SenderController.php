<?php

namespace App\Http\Controllers\Appeal;

use App\Http\Controllers\Controller;
use App\Http\Resources\Appeal\SenderResource;
use App\Models\Appeal\Appeal;
use App\Models\Base\User;

class SenderController extends Controller
{
    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return User::whereIn('id', Appeal::select('sender_id')->distinct()->pluck('sender_id'))
                ->getResource(resourceClass: SenderResource::class);
    }
}
