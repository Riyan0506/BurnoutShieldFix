<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE calendar_events MODIFY status ENUM('pending', 'synced', 'failed', 'completed') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE calendar_events MODIFY status ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'pending'");
    }
};

