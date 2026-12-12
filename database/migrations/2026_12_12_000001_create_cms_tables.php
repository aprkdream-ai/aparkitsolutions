<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // One row per content item; 'data' has the same shape as the matching content/*.php entry.
        Schema::create('content_entries', function (Blueprint $table) {
            $table->id();
            $table->string('collection', 50);
            $table->string('slug', 150);
            $table->unsignedInteger('position')->default(0);
            $table->longText('data');
            $table->timestamps();
            $table->unique(['collection', 'slug']);
        });

        // Overrides only: "site.*" replaces a config value, "txt.*" replaces a text from content/texts.php.
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 150)->primary();
            $table->longText('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('content_entries');
        Schema::dropIfExists('users');
    }
};
