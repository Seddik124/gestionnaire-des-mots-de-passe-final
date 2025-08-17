<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PasswordShare;
use Carbon\Carbon;

class CleanExpiredShares extends Command
{
    protected $signature = 'shares:clean';
    protected $description = 'Supprime les partages expirés';

    public function handle()
    {
        $count = PasswordShare::where('has_expiration', true)
            ->where('expires_at', '<=', Carbon::now())
            ->delete();

        $this->info("$count partages expirés ont été supprimés.");
        return 0;
    }
}
