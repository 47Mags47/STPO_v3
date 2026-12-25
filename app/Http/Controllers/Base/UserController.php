<?php

namespace App\Http\Controllers\Base;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrate\UserUpdateRequest;
use App\Models\Base\File;
use App\Models\Base\User;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class);
    }

    public function index() {
        if(request()->ajax() and !request()->inertia())
             return User::getResource();
    }

    public function edit(User $user)
    {
        return Inertia::render('base/users/edit');
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        if ($request->hasFile('avatar')) {
            $avatar = File::factory()->create([
                'disk' => 'public',
                'path' => 'avatars'
            ]);

            $request->file('avatar')->storeAs($avatar->path, $avatar->name, $avatar->disk);

            $avatar->setStatus('ok');
            $user->update(['avatar_id' => $avatar?->id]);
        }

        $user->update($request->validated());

        return redirect()->route('dashboard')->with('success', 'Запись успешно обновлена');
    }

    public function show(User $user)
    {
        return Inertia::render('base/users/show', [
            'user' => fn() => $user->toResource(),
        ]);
    }
}
