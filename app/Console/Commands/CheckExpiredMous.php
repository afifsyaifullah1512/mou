<?php

namespace App\Console\Commands;

use App\Models\Mou;
use Illuminate\Console\Command;

class CheckExpiredMous extends Command
{
    protected $signature   = 'mou:check-expired';
    protected $description = 'Tandai MOU yang sudah melewati masa berlaku menjadi status expired';

    public function handle(): void
    {
        $count = Mou::where('status', 'active')
            ->whereDate('valid_until', '<', now())
            ->update(['status' => 'expired']);

        $this->info("$count MOU ditandai sebagai expired.");
    }
}
