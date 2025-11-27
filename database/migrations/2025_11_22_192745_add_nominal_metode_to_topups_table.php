<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            if (!Schema::hasColumn('topups', 'nominal')) {
                $table->decimal('nominal', 12, 2)->nullable()->after('amount');
            }
            if (!Schema::hasColumn('topups', 'metode')) {
                $table->string('metode')->nullable()->after('nominal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('topups', function (Blueprint $table) {
            $table->dropColumn(['nominal', 'metode']);
        });
    }
};
