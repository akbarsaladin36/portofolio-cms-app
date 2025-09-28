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
        Schema::create('users', function (Blueprint $table) {
            $table->integer('user_id',true);
            $table->string('uuid', 200)->nullable();
            $table->string('username', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('password',200)->nullable();
            $table->string('first_name',150)->nullable();
            $table->string('last_name',150)->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number',20)->nullable();
            $table->string('status',10)->nullable();
            $table->string('role',10)->nullable();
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
        Schema::dropIfExists('users');
    }
};
