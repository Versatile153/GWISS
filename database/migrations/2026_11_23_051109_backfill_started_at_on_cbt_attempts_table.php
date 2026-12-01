<?php

// database/migrations/xxxx_xx_xx_backfill_started_at_on_cbt_attempts.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('cbt_attempts')
            ->whereNull('started_at')
            ->update(['started_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        // No-op — we don't want to wipe real start times.
    }
};
