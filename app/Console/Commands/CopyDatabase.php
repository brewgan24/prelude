<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

#[Signature('app:copy-database
    {--from= : Path to the source SQLite file (default: database/database.sqlite)}
    {--to= : Target connection name (default: the default connection)}
    {--force : Skip the confirmation prompt}')]
#[Description('Copy application data from a SQLite file into another database (e.g. MySQL or PostgreSQL)')]
class CopyDatabase extends Command
{
    /**
     * Tables to copy, in an order that satisfies foreign keys.
     * Runtime tables (sessions, cache, jobs, migrations, ...) are rebuilt automatically and skipped.
     *
     * @var list<string>
     */
    public const TABLES = [
        'users',
        'categories',
        'dietary_badges',
        'menu_items',
        'dietary_badge_menu_item',
        'menu_assets',
        'activity_logs',
    ];

    protected const SOURCE = 'copy_source';

    protected const CHUNK = 500;

    public function handle(): int
    {
        $path = $this->option('from') ?: database_path('database.sqlite');
        $target = $this->option('to') ?: config('database.default');

        if (! is_file($path)) {
            $this->components->error("Source SQLite file not found: {$path}");

            return self::FAILURE;
        }

        config(['database.connections.'.self::SOURCE => [
            'driver' => 'sqlite',
            'database' => $path,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);

        $source = DB::connection(self::SOURCE);
        $destination = DB::connection($target);

        if ($destination->getDriverName() === 'sqlite' && realpath($destination->getDatabaseName()) === realpath($path)) {
            $this->components->error('Source and target are the same database.');

            return self::FAILURE;
        }

        $this->components->info(sprintf(
            'Copy %s → [%s] %s',
            $path,
            $destination->getDriverName(),
            $destination->getDatabaseName(),
        ));

        if (! $this->option('force') && ! $this->confirm('All existing rows in the target tables will be replaced. Continue?')) {
            return self::FAILURE;
        }

        $tables = array_values(array_filter(
            self::TABLES,
            fn (string $table) => Schema::connection(self::SOURCE)->hasTable($table) && Schema::connection($target)->hasTable($table),
        ));

        $summary = [];

        Schema::connection($target)->withoutForeignKeyConstraints(function () use ($tables, $source, $destination, $target, &$summary) {
            // Clear children first, then copy parents first.
            foreach (array_reverse($tables) as $table) {
                $destination->table($table)->delete();
            }

            foreach ($tables as $table) {
                $columns = array_values(array_intersect(
                    Schema::connection(self::SOURCE)->getColumnListing($table),
                    Schema::connection($target)->getColumnListing($table),
                ));

                $copied = $this->copyTable($source, $destination, $table, $columns);
                $this->resetSequence($destination, $table, $columns);

                $summary[] = [$table, $source->table($table)->count(), $copied, $destination->table($table)->count()];
            }
        });

        $this->table(['Table', 'Source rows', 'Copied', 'Target rows'], $summary);

        $mismatch = collect($summary)->first(fn (array $row) => $row[1] !== $row[3]);

        if ($mismatch) {
            $this->components->error("Row count mismatch in [{$mismatch[0]}].");

            return self::FAILURE;
        }

        $this->components->info('Done. Run `php artisan cache:clear` to rebuild cached data.');

        return self::SUCCESS;
    }

    /**
     * @param  list<string>  $columns
     */
    protected function copyTable(Connection $source, Connection $destination, string $table, array $columns): int
    {
        $copied = 0;
        $orderBy = in_array('id', $columns, true) ? 'id' : $columns[0];

        $source->table($table)
            ->select($columns)
            ->orderBy($orderBy)
            ->chunk(self::CHUNK, function ($rows) use ($destination, $table, &$copied) {
                $destination->table($table)->insert(
                    $rows->map(fn ($row) => (array) $row)->all()
                );

                $copied += $rows->count();
            });

        return $copied;
    }

    /**
     * PostgreSQL sequences are not advanced by explicit ids; keep them in sync.
     * (MySQL and SQLite advance AUTO_INCREMENT automatically.)
     *
     * @param  list<string>  $columns
     */
    protected function resetSequence(Connection $destination, string $table, array $columns): void
    {
        if ($destination->getDriverName() !== 'pgsql' || ! in_array('id', $columns, true)) {
            return;
        }

        $destination->statement(
            "SELECT setval(pg_get_serial_sequence(?, 'id'), COALESCE((SELECT MAX(id) FROM \"{$table}\"), 0) + 1, false)",
            [$table],
        );
    }
}
