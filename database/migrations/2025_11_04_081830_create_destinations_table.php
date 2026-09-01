<?php

use App\Models\Location;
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
        Schema::create('destinations', function (Blueprint $table) {
            $table->foreignUuid('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->foreignIdFor(Location::class)->constrained()->cascadeOnDelete();
            $table->tinyInteger('order')->unsigned();
            $table->smallInteger('number_of_nights')->unsigned();
            $table->boolean('requires_visa');
            $table->smallInteger('visa_preparation_days')->unsigned()->nullable();
            $table->primary(['tour_id', 'location_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
