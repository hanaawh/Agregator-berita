<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE `beritas` DROP INDEX `beritas_link_unique`');
        DB::statement('ALTER TABLE `beritas` MODIFY `link` TEXT NOT NULL');
        DB::statement('ALTER TABLE `beritas` ADD INDEX `beritas_link_index` (`link`(255))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE `beritas` DROP INDEX `beritas_link_index`');
        DB::statement('ALTER TABLE `beritas` MODIFY `link` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `beritas` ADD UNIQUE INDEX `beritas_link_unique` (`link`)');
    }
};
