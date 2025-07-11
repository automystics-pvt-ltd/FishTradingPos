<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('aadhaar')->nullable();
            
            $table->text('address')->nullable();
            $table->string('reference')->nullable();
        });
    }

    public function down(): void {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['aadhaar', 'mobile', 'address', 'reference']);
        });
    }
};
