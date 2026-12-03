<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('home_page_settings')) {
            Schema::create('home_page_settings', function (Blueprint $table) {
                $table->id();

                // Travel Experience Section
                $table->string('travel_title')->nullable();
                $table->string('travel_bg_image')->nullable();

                // Experience Cards Slider Section
                $table->string('experience_bg_image')->nullable();

                // Why Choose Us Section
                $table->string('why_subtitle')->nullable();
                $table->string('why_title')->nullable();

                // Emergency Medical Care Section
                $table->string('emergency_title')->nullable();
                $table->string('emergency_phone_1')->nullable();
                $table->string('emergency_phone_2')->nullable();
                $table->text('emergency_description')->nullable();
                $table->string('emergency_btn_1_text')->nullable();
                $table->string('emergency_btn_1_url')->nullable();
                $table->string('emergency_btn_2_text')->nullable();
                $table->string('emergency_btn_2_url')->nullable();
                $table->string('emergency_image')->nullable();
                $table->string('emergency_image_title')->nullable();

                // Services Section Header
                $table->string('services_bg_title')->nullable();
                $table->string('services_title')->nullable();
                $table->string('services_btn_text')->nullable();
                $table->string('services_btn_url')->nullable();

                // Med Vacation Advantage Section
                $table->string('advantage_title')->nullable();
                $table->text('advantage_subtitle')->nullable();
                $table->string('advantage_image')->nullable();
                $table->string('advantage_image_title')->nullable();
                $table->string('advantage_btn_text')->nullable();
                $table->string('advantage_btn_url')->nullable();

                // Testimonials Section Header
                $table->string('testimonial_label')->nullable();
                $table->string('testimonial_title')->nullable();
                $table->string('testimonial_btn_text')->nullable();
                $table->string('testimonial_btn_url')->nullable();

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('home_section_items')) {
            Schema::create('home_section_items', function (Blueprint $table) {
                $table->id();
                $table->string('section_type')->index();
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('link')->nullable();
                $table->string('badge_text')->nullable();
                $table->integer('sort_order')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_section_items');
        Schema::dropIfExists('home_page_settings');
    }
};
