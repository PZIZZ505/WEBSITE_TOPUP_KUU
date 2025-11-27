<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            // Tambah kolom baru jika belum ada
            if (!Schema::hasColumn('topups', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('amount');
            }

            if (!Schema::hasColumn('topups', 'currency')) {
                $table->string('currency')->default('IDR')->after('payment_method');
            }

            if (!Schema::hasColumn('topups', 'status')) {
                $table->string('status')->default('pending')->after('currency');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            // Hapus kolom ketika rollback
            if (Schema::hasColumn('topups', 'payment_method')) {
                $table->dropColumn('payment_method');
            }

            if (Schema::hasColumn('topups', 'currency')) {
                $table->dropColumn('currency');
            }

            if (Schema::hasColumn('topups', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
