<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('menu')->nullable(); // which header menu it sits under
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // notice, news, event
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->string('attachment')->nullable();
            $table->dateTime('event_date')->nullable();
            $table->string('venue')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_popup')->default(false);
            $table->dateTime('published_at')->useCurrent();
            $table->timestamps();
            $table->index(['type', 'published_at']);
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name', 30);
            $table->string('slug')->unique();
            $table->string('faculty')->nullable();
            $table->string('duration')->nullable();
            $table->unsignedInteger('seats')->nullable();
            $table->text('summary')->nullable();
            $table->text('eligibility')->nullable();
            $table->text('subjects')->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('designation');
            $table->string('group', 30); // committee, admin, teaching, non_teaching
            $table->string('department')->nullable();
            $table->string('qualification')->nullable();
            $table->string('photo')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->longText('message')->nullable(); // shown as "Message from ..." when filled
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->date('album_date')->nullable();
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();
            $table->string('file');
            $table->dateTime('published_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('program')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['inquiries', 'downloads', 'albums', 'people', 'programs', 'posts', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
