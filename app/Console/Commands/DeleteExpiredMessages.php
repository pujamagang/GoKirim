<?php

namespace App\Console\Commands;

use App\Models\Message;
use Illuminate\Console\Command;

class DeleteExpiredMessages extends Command
{
    protected $signature   = 'messages:delete-expired';
    protected $description = 'Hapus pesan yang sudah melewati 24 jam setelah order selesai/batal';

    public function handle(): int
    {
        $deleted = Message::whereNotNull('expires_at')
                          ->where('expires_at', '<=', now())
                          ->delete();

        $this->info("[messages:delete-expired] Berhasil menghapus {$deleted} pesan expired.");

        return Command::SUCCESS;
    }
}