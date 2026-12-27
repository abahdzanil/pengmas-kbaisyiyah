<?php

namespace App\Console\Commands;

use App\Services\InstagramNewsSyncService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Throwable;

#[AsCommand(name: 'instagram:sync-news')]
class SyncInstagramNews extends Command
{
    protected $description = 'Import posting Instagram terbaru sebagai berita website';

    public function handle(InstagramNewsSyncService $sync): int
    {
        try {
            $created = $sync->syncLatest();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Berhasil menambahkan {$created} berita baru dari Instagram.");

        return self::SUCCESS;
    }
}
