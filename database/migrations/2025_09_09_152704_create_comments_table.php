<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->integer('comment_id', true);
            $table->string('post_code', 200)->nullable();
            $table->string('user_uuid', 200)->nullable();
            $table->string('code', 200)->nullable();
            $table->string('title', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 30)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->string('created_by_uuid', 200)->nullable();
            $table->string('created_by_username', 100)->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->string('updated_by_uuid', 200)->nullable();
            $table->string('updated_by_username', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
