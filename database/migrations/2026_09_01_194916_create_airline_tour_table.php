<?php

use App\Models\Airline;
use App\Models\Tour;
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
        Schema::create('airline_tour', function (Blueprint $table) {
            $table->foreignIdFor(Airline::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Tour::class)->constrained()->cascadeOnDelete();
            $table->primary(['airline_id', 'tour_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_tour');
    }
};
