<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Enquiry recovery fix (2026-12-04):
 * - messages: varchar(255) -> LONGTEXT (long messages were failing to save)
 * - add city + page_url (the forms send them, the admin list shows them, but the columns were missing)
 * - every optional column nullable
 * Already applied on live via phpMyAdmin; safe to run again (checks first).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('contact_enquiries')) {
            return;
        }
        DB::statement('ALTER TABLE `contact_enquiries` MODIFY `messages` LONGTEXT NULL');
        DB::statement('ALTER TABLE `contact_enquiries` MODIFY `name` VARCHAR(255) NULL');
        DB::statement('ALTER TABLE `contact_enquiries` MODIFY `email` VARCHAR(255) NULL');
        DB::statement('ALTER TABLE `contact_enquiries` MODIFY `phone` VARCHAR(255) NULL');

        Schema::table('contact_enquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_enquiries', 'city')) {
                $table->string('city', 255)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('contact_enquiries', 'page_url')) {
                $table->text('page_url')->nullable()->after('messages');
            }
        });
    }

    public function down(): void
    {
        // Intentionally not shrinking messages back to 255 (would cut data).
    }
};
