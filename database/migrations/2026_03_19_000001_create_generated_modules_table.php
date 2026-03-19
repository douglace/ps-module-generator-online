<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generated_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('module_name');
            $table->string('display_name');
            $table->string('author_name');
            $table->enum('prestashop_version', ['8', '9']);
            $table->json('config');
            $table->unsignedInteger('file_count')->default(0);
            $table->unsignedInteger('file_size')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generated_modules');
    }
};
