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
        Schema::table('sliders', function (Blueprint $table) {
            if (!Schema::hasColumn('sliders', 'title')) {
                $table->string('title')->nullable()->after('sr_no');
            }
            if (!Schema::hasColumn('sliders', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('title');
            }
            if (!Schema::hasColumn('sliders', 'description')) {
                $table->text('description')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('sliders', 'btn_text_1')) {
                $table->string('btn_text_1')->nullable()->after('description');
            }
            if (!Schema::hasColumn('sliders', 'btn_url_1')) {
                $table->string('btn_url_1')->nullable()->after('btn_text_1');
            }
            if (!Schema::hasColumn('sliders', 'btn_text_2')) {
                $table->string('btn_text_2')->nullable()->after('btn_url_1');
            }
            if (!Schema::hasColumn('sliders', 'btn_url_2')) {
                $table->string('btn_url_2')->nullable()->after('btn_text_2');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $columns = [
                'title',
                'subtitle',
                'description',
                'btn_text_1',
                'btn_url_1',
                'btn_text_2',
                'btn_url_2',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('sliders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
