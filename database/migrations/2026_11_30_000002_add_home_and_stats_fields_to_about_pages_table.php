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
        Schema::table('about_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('about_pages', 'home_about_image')) {
                $table->string('home_about_image')->nullable()->after('about_image');
            }
            if (!Schema::hasColumn('about_pages', 'experience_badge_text')) {
                $table->string('experience_badge_text')->nullable()->after('experience_years');
            }
            if (!Schema::hasColumn('about_pages', 'about_btn_text')) {
                $table->string('about_btn_text')->nullable()->after('about_description_3');
            }
            if (!Schema::hasColumn('about_pages', 'about_btn_link')) {
                $table->string('about_btn_link')->nullable()->after('about_btn_text');
            }

            // Homepage Stats Section
            if (!Schema::hasColumn('about_pages', 'stat_1_number')) {
                $table->string('stat_1_number')->nullable()->default('300');
            }
            if (!Schema::hasColumn('about_pages', 'stat_1_suffix')) {
                $table->string('stat_1_suffix')->nullable()->default('+');
            }
            if (!Schema::hasColumn('about_pages', 'stat_1_label')) {
                $table->string('stat_1_label')->nullable()->default('Top Hospitals');
            }

            if (!Schema::hasColumn('about_pages', 'stat_2_number')) {
                $table->string('stat_2_number')->nullable()->default('300');
            }
            if (!Schema::hasColumn('about_pages', 'stat_2_suffix')) {
                $table->string('stat_2_suffix')->nullable()->default('+');
            }
            if (!Schema::hasColumn('about_pages', 'stat_2_label')) {
                $table->string('stat_2_label')->nullable()->default('Specialist Doctors');
            }

            if (!Schema::hasColumn('about_pages', 'stat_3_number')) {
                $table->string('stat_3_number')->nullable()->default('120');
            }
            if (!Schema::hasColumn('about_pages', 'stat_3_suffix')) {
                $table->string('stat_3_suffix')->nullable()->default('+');
            }
            if (!Schema::hasColumn('about_pages', 'stat_3_label')) {
                $table->string('stat_3_label')->nullable()->default('Medical Treatments');
            }

            if (!Schema::hasColumn('about_pages', 'stat_4_number')) {
                $table->string('stat_4_number')->nullable()->default('98');
            }
            if (!Schema::hasColumn('about_pages', 'stat_4_suffix')) {
                $table->string('stat_4_suffix')->nullable()->default('%');
            }
            if (!Schema::hasColumn('about_pages', 'stat_4_label')) {
                $table->string('stat_4_label')->nullable()->default('Patient Satisfaction');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            $cols = [
                'home_about_image',
                'experience_badge_text',
                'about_btn_text',
                'about_btn_link',
                'stat_1_number',
                'stat_1_suffix',
                'stat_1_label',
                'stat_2_number',
                'stat_2_suffix',
                'stat_2_label',
                'stat_3_number',
                'stat_3_suffix',
                'stat_3_label',
                'stat_4_number',
                'stat_4_suffix',
                'stat_4_label',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('about_pages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
