<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', [
                'In Progress',
                'approved',
                'checked_in',
                'complete',
                'completed',
                'rejected',
                'cancelled',
            ])->default('In Progress')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('bookings')->where('status', 'cancelled')->exists()) {
            throw new RuntimeException(
                'Cannot remove the cancelled booking status while bookings use it.'
            );
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', [
                'In Progress',
                'approved',
                'checked_in',
                'complete',
                'completed',
                'rejected',
            ])->default('In Progress')->change();
        });
    }
};
