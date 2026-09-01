<?php 
 
use Illuminate\Database\Migrations\Migration; 
use Illuminate\Database\Schema\Blueprint; 
use Illuminate\Support\Facades\Schema; 
 
return new class extends Migration 
{ 
    public function up(): void 
    { 
        Schema::table('products', function (Blueprint $table) { 
            $table->foreign('user_id')->after('id')->nullable();
                  ->references('id')
                  ->on('users');
        }); 
    } 
 
    public function down(): void 
    { 
        Schema::table('products', function (Blueprint $table) { 
            $table->dropForeign(['user_id']); 
        }); 
    } 
};