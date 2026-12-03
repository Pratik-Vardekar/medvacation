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
        Schema::table('contact_details', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_details', 'secondary_phone')) {
                $table->string('secondary_phone')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('contact_details', 'twitter')) {
                $table->string('twitter')->nullable()->after('linkedin');
            }
            if (!Schema::hasColumn('contact_details', 'newsletter_title')) {
                $table->string('newsletter_title')->nullable()->after('twitter');
            }
            if (!Schema::hasColumn('contact_details', 'footer_logo')) {
                $table->string('footer_logo')->nullable()->after('newsletter_title');
            }
            if (!Schema::hasColumn('contact_details', 'footer_phone')) {
                $table->string('footer_phone')->nullable()->after('footer_logo');
            }
            if (!Schema::hasColumn('contact_details', 'footer_email')) {
                $table->string('footer_email')->nullable()->after('footer_phone');
            }
            if (!Schema::hasColumn('contact_details', 'footer_address')) {
                $table->text('footer_address')->nullable()->after('footer_email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_details', function (Blueprint $table) {
            foreach (
                [
                    'secondary_phone',
                    'twitter',
                    'newsletter_title',
                    'footer_logo',
                    'footer_phone',
                    'footer_email',
                    'footer_address',
                ] as $col
            ) {
                if (Schema::hasColumn('contact_details', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
