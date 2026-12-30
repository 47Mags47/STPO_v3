<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

#[Signature('app:db-diff')]
#[Description('Сохраняет дампы структуры боевой БД и БД из миграций')]
class DbDiff extends Command
{
    private string $diffDatabase;
    private string $dumpDir;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $conn = config('database.connections.' . config('database.default'));
        $this->diffDatabase = $conn['database'] . '_diff';
        $this->dumpDir      = storage_path('app/schema-diff');

        if (!is_dir($this->dumpDir)) {
            mkdir($this->dumpDir, 0755, true);
        }

        $currentDump  = $this->dumpDir . '/current.sql';
        $migratedDump = $this->dumpDir . '/migrated.sql';

        // --- 1. Дамп структуры боевой БД ---
        $this->info('Делаю дамп структуры [' . $conn['database'] . ']...');

        if (!$this->dumpSchema($conn, $conn['database'], $currentDump)) {
            return Command::FAILURE;
        }

        $this->info('Сохранено: ' . $currentDump);

        // --- 2. Чистая база из миграций ---
        $this->info('Создаю базу [' . $this->diffDatabase . '] и прогоняю миграции...');

        try {
            DB::statement('DROP DATABASE IF EXISTS ' . $this->diffDatabase);
            DB::statement('CREATE DATABASE ' . $this->diffDatabase
                . ' CHARACTER SET ' . ($conn['charset'] ?? 'utf8mb4')
                . ' COLLATE ' . ($conn['collation'] ?? 'utf8mb4_unicode_ci'));

            config()->set('database.connections.schema_diff', array_merge($conn, [
                'database' => $this->diffDatabase,
            ]));
            DB::purge('schema_diff');

            Artisan::call('migrate', ['--database' => 'schema_diff', '--force' => true]);
        } catch (\Throwable $e) {
            $this->error('Миграции падают на чистой базе: ' . $e->getMessage());
            $this->dropDiffDatabase();

            return Command::FAILURE;
        }

        // --- 3. Дамп эталонной структуры ---
        $this->info('Делаю дамп структуры [' . $this->diffDatabase . ']...');

        if (!$this->dumpSchema($conn, $this->diffDatabase, $migratedDump)) {
            $this->dropDiffDatabase();

            return Command::FAILURE;
        }

        $this->dropDiffDatabase();
        $this->info('Сохранено: ' . $migratedDump);

        $this->info('✓ Готово. Дампы в ' . $this->dumpDir);

        return Command::SUCCESS;
    }

    private function dumpSchema(array $conn, string $database, string $path): bool
    {
        $process = new Process([
            'mysqldump',
            '-h',
            $conn['host'],
            '-P',
            (string) ($conn['port'] ?? 3306),
            '-u',
            $conn['username'],
            '-p' . $conn['password'],
            '--no-data',
            '--skip-comments',
            '--routines',
            '--triggers',
            $database,
        ]);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            $this->error('mysqldump завершился с ошибкой: ' . trim($process->getErrorOutput()));

            return false;
        }

        file_put_contents($path, $process->getOutput());

        return true;
    }

    private function dropDiffDatabase(): void
    {
        try {
            DB::connection(config('database.default'))
                ->statement('DROP DATABASE IF EXISTS ' . $this->diffDatabase);
        } catch (\Throwable) {
            // база может быть уже недоступна — не мешаем завершению
        }
    }
}
