<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_activity', function (Blueprint $table) {
    $table->id();
    $table->string('action', 20);
    $table->string('table_name', 50);
    $table->unsignedBigInteger('record_id')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::table('log_activity', function (Blueprint $table) {
            $table->dropColumn('record_id');
        });
    }
};
