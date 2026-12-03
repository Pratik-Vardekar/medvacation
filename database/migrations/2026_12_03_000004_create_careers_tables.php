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
        if (!Schema::hasTable('career_pages')) {
            Schema::create('career_pages', function (Blueprint $table) {
                $table->id();
                $table->string('hero_title')->default('Career');
                $table->string('section_label')->default('Join Our Team');
                $table->text('section_title')->nullable();
                $table->text('section_description')->nullable();
                $table->string('benefits_label')->default('WHY JOIN US');
                $table->text('benefits_title')->nullable();
                $table->string('apply_email')->default('info@medvacations.care');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('career_items')) {
            Schema::create('career_items', function (Blueprint $table) {
                $table->id();
                $table->string('type', 30)->default('job')->index();
                $table->integer('sr_no')->default(1);
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('meta_label')->nullable();
                $table->text('meta_text')->nullable();
                $table->string('button_text')->nullable();
                $table->string('apply_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_items');
        Schema::dropIfExists('career_pages');
    }
};
