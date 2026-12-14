<?php

namespace App\Http\Controllers\Christmas;

use App\Http\Controllers\Controller;
use App\Models\Christmas\ChristmasTree;
use App\Models\Christmas\ChristmasTreeDecoration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class ChristmasTreeController extends Controller
{
    public function index()
    {
        return Inertia::render('Christmas/index', [
            // Если вернёт NULL, значит, сегодня не декабрь/январь
            'tree' => ChristmasTree::getCurrentTree(),
        ]);
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer'],
            'decoration' => ['required_without:delete', 'string', 'max:255'],
            'position' => ['required_without:delete', 'string', 'max:255'],
            'delete' => ['nullable', 'boolean'],
        ]);

        $tree = ChristmasTree::whereDate('started_at', '<=', today())
            ->whereDate('ended_at', '>=', today())
            ->firstOrFail();

        $user = $request->user();

        DB::transaction(function () use ($data, $tree, $user) {
            // Блокируем пользователя для защиты от параллельного добавления.
            $user->newQuery()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $decoration = null;

            if (!empty($data['id'])) {
                $decoration = $tree->decorations()
                    ->where('user_id', $user->id)
                    ->findOrFail($data['id']);
            }

            // Удаление.
            if ($data['delete'] ?? false) {
                abort_if(!$decoration, 404);

                $decoration->delete();

                return;
            }

            // Проверка лимита при добавлении.
            if (!$decoration) {
                $count = $tree->decorations()
                    ->where('user_id', $user->id)
                    ->count();

                if ($count >= 3) {
                    throw ValidationException::withMessages([
                        'decoration' => 'Можно разместить максимум 3 украшения.',
                    ]);
                }

                $decoration = new ChristmasTreeDecoration();
                $decoration->tree_id = $tree->id;
                $decoration->user_id = $user->id;
            }

            $decoration->decoration = $data['decoration'];
            $decoration->position = $data['position'];

            $decoration->save();
        });

        return back()->with('success', 'Ёлка обновлена.');
    }

}
