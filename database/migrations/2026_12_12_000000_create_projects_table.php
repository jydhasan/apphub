<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('type');
            $t->text('description');
            $t->string('version')->nullable();
            $t->string('file_path')->nullable();
            $t->string('file_size')->nullable();
            $t->string('external_url')->nullable();
            $t->string('source_url')->nullable();
            $t->unsignedInteger('downloads')->default(0);
            $t->boolean('published')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('projects'); }
};
