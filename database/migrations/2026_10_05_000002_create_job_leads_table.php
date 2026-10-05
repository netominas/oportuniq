<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vagas coletadas das fontes oficiais, aguardando virar artigo
        Schema::create('job_leads', function (Blueprint $table) {
            $table->id();
            $table->string('source', 30);
            $table->string('external_id', 64);
            $table->string('title');
            $table->string('company');
            $table->string('company_logo', 500)->nullable();
            $table->string('type', 50)->nullable();
            $table->longText('description');
            $table->string('apply_url', 1000);
            $table->timestamp('source_published_at')->nullable();
            $table->date('deadline')->nullable();
            $table->json('raw')->nullable();
            $table->string('status', 20)->default('new')->index(); // new, skipped, written, failed
            $table->string('note')->nullable();
            $table->foreignId('job_post_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['source', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_leads');
    }
};
