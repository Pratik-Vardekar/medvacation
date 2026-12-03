<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('affiliations')) {
            Schema::create('affiliations', function (Blueprint $table) {
                $table->id();
                $table->integer('sr_no')->default(1);
                $table->string('title')->nullable();
                $table->string('image');
                $table->string('layout_size')->default('normal'); // normal, large, wide
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliations');
    }
};
