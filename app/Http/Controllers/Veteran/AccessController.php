<?php

namespace App\Http\Controllers\Veteran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Veteran\AccessDestroyRequest;
use App\Http\Requests\Veteran\AccessStoreRequest;
use App\Models\Auth\Permission;
use App\Models\Auth\PermissionGroup;
use App\Models\Auth\UserPermission;
use Inertia\Inertia;

class AccessController extends Controller
{
    public function index()
    {
        $this->authorize('manage-veteran-accesses');

        $permissions = collect([
            Permission::byCode('veteran_admin'),
            Permission::byCode('veteran_worker')
        ]);

        $user_permissions = UserPermission::query()
            ->whereIn('permission_id', $permissions->pluck('id'))
            ->getResource();

        if(request()->ajax() and !request()->inertia())
            return  $user_permissions;

        return Inertia::render('veteran/accesses/index', [
            'user_permissions' => fn() => $user_permissions,
            'permissions' => fn() => $permissions->toResourceCollection()
        ]);
    }

    public function create()
    {
        $this->authorize('manage-veteran-accesses');

        return Inertia::render('veteran/accesses/create', [
            'permissions'   => fn() => PermissionGroup::byCode('veteran')->permissions->toResourceCollection()
        ]);
    }

    public function store(AccessStoreRequest $request)
    {
        $this->authorize('manage-veteran-accesses');

        UserPermission::create($request->validated());

        return redirect()->route('veteran.accesses.index')->with('success', 'Запись успешно сохранена');
    }

    public function destroy(AccessDestroyRequest $request)
    {
        $this->authorize('manage-veteran-accesses');

        UserPermission::query()
            ->where('permission_id', $request->validated('permission_id'))
            ->where('user_id', $request->validated('user_id'))
            ->where('division_id', $request->validated('division_id'))
            ->get()
            ->each(fn($permission) => $permission->delete());

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
