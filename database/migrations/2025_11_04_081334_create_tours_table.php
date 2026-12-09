<?php

use App\Models\Airline;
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
        Schema::create('tours', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('type', 1)->index();
            $table->char('travel_type', 1)->index();
            $table->string('title');
            $table->string('slug')->unique()->index();
            $table->foreignIdFor(Location::class, 'origin_id')->index()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->tinyInteger('status')->unsigned()->index();
            $table->tinyInteger('number_of_nights')->unsigned()->nullable();
            $table->char('payment_type', 1);
            $table->softDeletes();
            $table->timestamps();
            $table->json('meta')->default(json_encode(null));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
