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
            $table->string('student_id')->nullable(); // Yêu cầu bài tập
            $table->string('provider_name')->nullable(); // google/facebook
            $table->string('provider_id')->nullable();
            
            // SỬA TẠI ĐÂY: Đổi string thành text để lưu link ảnh dài của Facebook
            $table->text('avatar')->nullable(); 
            
            $table->string('password')->nullable()->change(); // Để login MXH không cần pass
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['student_id', 'provider_name', 'provider_id', 'avatar']);
        });
    }
};