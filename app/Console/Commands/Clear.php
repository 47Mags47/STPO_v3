<?php

namespace App\Console\Commands;

use App\Models\Base\File;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class Clear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизирует локальное хранилище с БД: удаляет файлы без записей и помечает отсутствующие физически';

    /**
     * Файлы, которые нельзя удалять, даже если на них нет записи в БД.
     * Формат: [disk => [relative_path, ...]].
     *
     * @var array<string, string[]>
     */
    private array $protectedFiles = [
        'public' => ['avatars/default.png'],
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->cleanStorage();
        $this->markMissingFiles();
        $this->purgeTrashedFiles();

        return self::SUCCESS;
    }

    /**
     * Удаляет физические файлы, для которых нет записи в БД.
     */
    private function cleanStorage(): void
    {
        $this->info('Очистка локального хранилища');

        // Индекс абсолютных путей всех файлов, закреплённых за активными записями БД
        $knownPaths = $this->knownStoragePaths();

        // Один и тот же файл может быть виден сразу с нескольких дисков
        // (диск `local` включает вложенные в него диски), поэтому дедуплицируем по абсолютному пути
        $handled = [];
        $deleted = 0;

        foreach ($this->localDisks() as $disk) {
            $storage = Storage::disk($disk);

            foreach ($storage->allFiles() as $localPath) {
                if ($this->isIgnored($disk, $localPath))
                    continue;

                $absolutePath = $this->normalizePath($storage->path($localPath));

                if (isset($handled[$absolutePath]))
                    continue;
                $handled[$absolutePath] = true;

                if (isset($knownPaths[$absolutePath]))
                    continue;

                $storage->delete($localPath);
                $deleted++;
                $this->line("  Удалён файл без записи в БД: [{$disk}] {$localPath}");
            }
        }

        $this->info("Удалено файлов без записи в БД: {$deleted}");
    }

    /**
     * Помечает (soft delete) записи, у которых отсутствует физический файл.
     */
    private function markMissingFiles(): void
    {
        $this->info('Пометка отсутствующих физически файлов');

        $marked = 0;

        File::query()
            ->select(['id', 'disk', 'path', 'name'])
            ->lazyById(1000)
            ->each(function (File $file) use (&$marked) {
                if (Storage::disk($file->disk)->exists($file->localPath))
                    return;

                $file->delete();
                $marked++;
                $this->line("  Помечен для удаления: [{$file->disk}] {$file->localPath}");
            });

        $this->info("Помечено файлов: {$marked}");
    }

    /**
     * Безвозвратно удаляет записи, помеченные более месяца назад.
     */
    private function purgeTrashedFiles(): void
    {
        $this->info('Удаление устаревших помеченных записей');

        $purged = File::onlyTrashed()
            ->where('deleted_at', '<', now()->subMonth())
            ->forceDelete();

        $this->info("Безвозвратно удалено записей: {$purged}");
    }

    /**
     * Индекс абсолютных путей всех файлов, закреплённых за активными записями БД.
     *
     * @return array<string, bool>
     */
    private function knownStoragePaths(): array
    {
        $paths = [];

        File::query()
            ->select(['id', 'disk', 'path', 'name'])
            ->lazyById(1000)
            ->each(function (File $file) use (&$paths) {
                $paths[$this->normalizePath($file->fullPath)] = true;
            });

        return $paths;
    }

    /**
     * Список локальных дисков.
     *
     * @return string[]
     */
    private function localDisks(): array
    {
        return array_keys(array_filter(
            config('filesystems.disks'),
            fn(array $disk) => ($disk['driver'] ?? null) === 'local'
        ));
    }

    /**
     * Определяет, нужно ли пропустить файл.
     */
    private function isIgnored(string $disk, string $localPath): bool
    {
        if (str_contains($localPath, '.gitignore'))
            return true;

        return in_array($localPath, $this->protectedFiles[$disk] ?? [], true);
    }

    /**
     * Приводит путь к единому виду для сравнения.
     */
    private function normalizePath(?string $path): string
    {
        return rtrim(str_replace('\\', '/', (string) $path), '/');
    }
}
