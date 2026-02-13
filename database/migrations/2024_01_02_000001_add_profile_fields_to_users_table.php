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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->text('bio')->nullable();
            $table->string('profession')->nullable();
            $table->json('skills')->nullable();
            $table->string('avatar')->nullable();
            $table->string('document')->nullable();
            $table->string('document_type')->nullable();
            $table->enum('role', ['member', 'admin'])->default('member');
            $table->boolean('is_active')->default(true);
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'bio', 'profession', 'skills', 'avatar',
                'document', 'document_type', 'role', 'is_active',
                'address', 'city', 'country'
            ]);
        });
    }
};
