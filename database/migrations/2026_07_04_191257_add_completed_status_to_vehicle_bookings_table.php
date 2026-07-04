<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE vehicle_bookings MODIFY status ENUM('pending_level_1', 'pending_level_2', 'approved', 'rejected', 'completed') DEFAULT 'pending_level_1'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE vehicle_bookings MODIFY status ENUM('pending_level_1', 'pending_level_2', 'approved', 'rejected') DEFAULT 'pending_level_1'");
    }
};