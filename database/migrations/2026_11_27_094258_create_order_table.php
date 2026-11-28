<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('order', 'transaction_id')) {
            Schema::table('order', function (Blueprint $table) {
                $table->string('transaction_id')
                    ->nullable()
                    ->unique()
                    ->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order', 'transaction_id')) {
            Schema::table('order', function (Blueprint $table) {
                $table->dropColumn('transaction_id');
            });
        }
    }
};