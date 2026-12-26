<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portfolio_projects')) {
            Schema::create('portfolio_projects', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->string('slug', 190)->unique();
                $table->string('category', 100);
                $table->string('client_name', 180)->nullable();
                $table->string('summary', 500);
                $table->text('description');
                $table->string('deliverables')->nullable();
                $table->year('year')->nullable();
                $table->string('cover_tag', 120);
                $table->string('cover_title', 180);
                $table->char('accent', 7)->default('#d46b45');
                $table->string('art_class', 80)->default('art-sunday');
                $table->text('thumbnail_url')->nullable();
                $table->text('video_url')->nullable();
                $table->boolean('featured')->default(false);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->index(['sort_order', 'created_at']);
                $table->index(['featured', 'sort_order']);
            });
        }

        if (!Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('email', 190);
                $table->string('project_type', 100)->nullable();
                $table->string('budget', 80)->nullable();
                $table->text('message');
                $table->string('status', 20)->default('new');
                $table->timestamps();
                $table->index(['status', 'created_at']);
                $table->index('email');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('portfolio_projects');
    }
};
