<?php

namespace App\Console\Commands;

use App\Support\WebpImages;
use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Report the savings without writing any files}';

    protected $description = 'Create lighter WebP copies of uploaded JPG/PNG photos (originals are never changed)';

    public function handle(): int
    {
        if (! WebpImages::supported()) {
            $this->error('PHP GD with WebP support is required.');

            return self::FAILURE;
        }

        $root = WebpImages::root();
        $files = (new Finder())->files()->in($root)
            ->exclude([WebpImages::DIR, 'documents'])
            ->name('/\.(jpe?g|png)$/i');

        $dry = (bool) $this->option('dry-run');
        $counts = [];
        $before = 0;
        $after = 0;

        foreach ($files as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            $result = WebpImages::convert($relative, $dry);
            $counts[$result['status']] = ($counts[$result['status']] ?? 0) + 1;
            $before += $result['before'];
            $after += $result['after'];
            if (in_array($result['status'], ['converted', 'would-convert'], true) && $this->output->isVerbose()) {
                $this->line(sprintf('%7d KB → %6d KB  %s', $result['before'] / 1024, $result['after'] / 1024, $relative));
            }
        }

        ksort($counts);
        foreach ($counts as $status => $n) {
            $this->line(str_pad($status, 14) . $n);
        }
        $this->info(sprintf(
            '%s: %.1f MB → %.1f MB (%d%% lighter)',
            $dry ? 'Estimated' : 'Done',
            $before / 1048576,
            $after / 1048576,
            $before > 0 ? round((1 - $after / $before) * 100) : 0
        ));

        return self::SUCCESS;
    }
}
