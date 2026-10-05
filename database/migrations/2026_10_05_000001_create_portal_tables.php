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
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('headline')->nullable();
            $table->text('description')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('website', 500)->nullable();
            $table->string('linkedin_url', 500)->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();

            // Dados da vaga (alimentam o schema JobPosting)
            $table->string('job_title');
            $table->string('employment_type', 30)->default('FULL_TIME');
            $table->string('seniority', 40)->nullable();
            $table->string('location')->default('Brasil');
            $table->string('applicant_country', 2)->default('BR');
            $table->decimal('salary_min', 10, 2)->nullable();
            $table->decimal('salary_max', 10, 2)->nullable();
            $table->string('salary_currency', 3)->default('BRL');
            $table->string('salary_unit', 10)->default('MONTH');
            $table->string('salary_text')->nullable();
            $table->json('requirements')->nullable();
            $table->json('benefits')->nullable();
            $table->json('faq')->nullable();

            // Link oficial de candidatura e origem (a origem nunca aparece no site)
            $table->string('apply_url', 500);
            $table->string('apply_source', 80)->nullable();
            $table->string('source_url', 500)->nullable();

            $table->string('image_url', 500)->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft')->index();
            $table->date('date_posted')->nullable();
            $table->date('valid_through')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('link_checked_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posts');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('categories');
    }
};
