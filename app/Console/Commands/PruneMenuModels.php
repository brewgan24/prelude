<?php

namespace App\Console\Commands;

use App\Models\MenuItem;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('app:prune-menu-models {--dry-run : List unused files without deleting them} {--min-age=60 : Only prune files older than this many minutes}')]
#[Description('Delete uploaded 3D model files that are no longer referenced by any menu item')]
class PruneMenuModels extends Command
{
    public function handle(): int
    {
        $disk = Storage::disk('public');
        $dryRun = (bool) $this->option('dry-run');
        $cutoff = now()->subMinutes(max(0, (int) $this->option('min-age')))->getTimestamp();

        $referenced = MenuItem::withTrashed()
            ->get(MenuItem::MODEL_FILE_COLUMNS)
            ->flatMap(fn (MenuItem $item) => array_values($item->only(MenuItem::MODEL_FILE_COLUMNS)))
            ->filter()
            ->flip();

        // Skip very recent files so an upload that is still being saved is never removed.
        $unused = collect($disk->allFiles(MenuItem::MODEL_FILE_DIRECTORY))
            ->reject(fn (string $path) => $referenced->has($path))
            ->filter(fn (string $path) => $disk->lastModified($path) <= $cutoff)
            ->values();

        if ($unused->isEmpty()) {
            $this->components->info('No unused 3D model files found.');

            return self::SUCCESS;
        }

        $bytes = 0;

        foreach ($unused as $path) {
            $size = $disk->size($path);
            $bytes += $size;

            if (! $dryRun) {
                $disk->delete($path);
            }

            $this->components->twoColumnDetail($path, number_format($size / 1048576, 2).' MB');
        }

        $summary = sprintf('%d file(s), %s MB', $unused->count(), number_format($bytes / 1048576, 2));

        $dryRun
            ? $this->components->warn("Dry run: {$summary} would be deleted.")
            : $this->components->info("Deleted {$summary}.");

        return self::SUCCESS;
    }
}
