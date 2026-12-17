<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('envelopes', function (Blueprint $table) {
            $table->boolean('is_gift')->default(false)->after('guest_category');
            $table->unsignedBigInteger('amount')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('envelopes', function (Blueprint $table) {
            $table->dropColumn('is_gift');
        });

        DB::table('envelopes')->whereNull('amount')->update(['amount' => 0]);

        Schema::table('envelopes', function (Blueprint $table) {
            $table->unsignedBigInteger('amount')->nullable(false)->change();
        });
    }
};
