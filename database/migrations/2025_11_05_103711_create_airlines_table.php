<?php

use App\Models\Image;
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
        Schema::create('airlines', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Image::class)->nullable();
            $table->string('name');
            $table->string('name_fa')->nullable();
            $table->char('country_code', 2);
            $table->char('iata_code', 2)->nullable()->unique();
            $table->char('icao_code', 3)->nullable()->unique();
            $table->foreign('country_code')->references('code')->on('countries')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airlines');
    }
};
