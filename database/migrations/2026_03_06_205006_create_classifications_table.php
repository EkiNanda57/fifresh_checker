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
    Schema::create('classifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('image_id')->constrained()->onDelete('cascade');

        $table->string('kelas');
        $table->decimal('prob_fresh', 5, 3);
        $table->string('tingkat_kesegaran');

        $table->timestamps();
    });
}
};
