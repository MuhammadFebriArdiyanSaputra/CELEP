<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('level');         // 1–6
            $table->unsignedTinyInteger('sub_bab');       // 1,2,3...
            $table->string('judul');
            $table->longText('konten_html')->nullable();  // rich text dari TinyMCE / Quill
            $table->string('video_url')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique(['level', 'sub_bab']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
