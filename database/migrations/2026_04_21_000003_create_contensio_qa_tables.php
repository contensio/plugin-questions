<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_qa_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name', 150)->nullable();
            $table->string('author_email', 200)->nullable();
            $table->string('title', 300);
            $table->string('slug', 300)->unique();
            $table->text('content')->nullable();
            $table->enum('status', ['open', 'closed', 'deleted'])->default('open');
            $table->json('tags')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->integer('vote_count')->default(0);
            $table->unsignedInteger('answer_count')->default(0);
            $table->unsignedBigInteger('accepted_answer_id')->nullable(); // no FK - avoids circular ref
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();

            $table->index('status');
            $table->index('vote_count');
            $table->index('answer_count');
            $table->index('created_at');
        });

        Schema::create('contensio_qa_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('contensio_qa_questions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name', 150)->nullable();
            $table->string('author_email', 200)->nullable();
            $table->text('content');
            $table->boolean('is_accepted')->default(false);
            $table->integer('vote_count')->default(0);
            $table->timestamps();

            $table->index(['question_id', 'is_accepted']);
            $table->index('vote_count');
        });

        Schema::create('contensio_qa_votes', function (Blueprint $table) {
            $table->id();
            $table->string('votable_type', 20);  // 'question' or 'answer'
            $table->unsignedBigInteger('votable_id');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->tinyInteger('value');         // 1 or -1
            $table->timestamp('created_at')->nullable();

            $table->index(['votable_type', 'votable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_qa_votes');
        Schema::dropIfExists('contensio_qa_answers');
        Schema::dropIfExists('contensio_qa_questions');
    }
};
