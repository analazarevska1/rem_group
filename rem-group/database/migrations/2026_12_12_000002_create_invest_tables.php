<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('name_mk');
            $table->string('name_en');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title_mk');
            $table->string('title_en');
            $table->string('location');
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->decimal('invested_amount', 15, 2)->default(0);
            $table->decimal('target_value', 15, 2);
            $table->decimal('target_return_percent', 5, 2);
            $table->decimal('progress_percent', 5, 2)->default(0);
            $table->string('image_path')->nullable();
            $table->text('description_mk');
            $table->text('description_en');
            $table->timestamps();
        });

        Schema::create('project_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->text('text_mk');
            $table->text('text_en');
            $table->timestamps();
        });

        Schema::create('category_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->smallInteger('year');
            $table->decimal('return_percent', 5, 2);
            $table->enum('figure_type', ['historical', 'simulated']);
            $table->timestamps();
        });

        Schema::create('investment_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_capital', 15, 2);
            $table->enum('status', ['draft', 'confirmed', 'reviewed'])->default('draft');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('plan_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investment_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->decimal('percent', 5, 2);
            $table->timestamps();
            $table->unique(['investment_plan_id', 'category_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 80);
            $table->string('subject_type', 80);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('plan_allocations');
        Schema::dropIfExists('investment_plans');
        Schema::dropIfExists('category_performance');
        Schema::dropIfExists('project_updates');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('categories');
    }
};
