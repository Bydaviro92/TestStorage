<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->string('title')->nullable();
        });

        DB::table('photos')
            ->whereNotNull('caption')
            ->update(['title' => DB::raw('caption')]);

        DB::table('photos')
            ->whereNull('title')
            ->update(['title' => 'Imagen sin título']);

        Schema::table('photos', function (Blueprint $table) {
            $table->dropColumn('caption');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->string('caption')->nullable();
        });

        DB::table('photos')->update(['caption' => DB::raw('title')]);

        Schema::table('photos', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
