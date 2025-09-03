<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->string('key');                    // e.g. "auth.login.title"
            $table->string('locale', 8);              // "en", "fr-CA"
            $table->string('tag')->nullable();        // "mobile", "web"
            $table->text('content');                  // translated string
            $table->timestamps();

            $table->unique(['key', 'locale']);        // one value per locale
            $table->index(['tag', 'locale', 'key']);  // common filters
        });
    }
    public function down(): void { Schema::dropIfExists('translations'); }
};
