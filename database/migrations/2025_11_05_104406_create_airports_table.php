<?php

use App\Models\City;
// use App\Models\Location;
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
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->char('country_code', 2);
            $table->foreignIdFor(City::class)->nullable();
            $table->string('name');
            $table->string('name_fa')->nullable();
            $table->char('iata_code', 3)->unique();
            $table->boolean('is_international');
            $table->foreign('country_code')->references('code')->on('countries')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airports');
    }
};
