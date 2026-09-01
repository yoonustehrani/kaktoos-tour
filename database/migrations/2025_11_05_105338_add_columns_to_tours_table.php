<?php

use App\Models\Airline;
use App\Models\InstalmentPlan;
use App\Models\TravelAgency;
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
        Schema::table('tours', function (Blueprint $table) {
            $table->after('status', function(Blueprint $table) {
                $table->foreignIdFor(Airline::class);
                // $table->foreignIdFor(TravelAgency::class)->index()->constrained()->cascadeOnDelete();
                // $table->foreignIdFor(Airline::class, 'departure_airline_id');
                // $table->foreignIdFor(Airline::class, 'return_airline_id');
                // $table->foreignIdFor(InstalmentPlan::class)->nullable()->index();
            });
        });
    }

    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            //
        });
    }
};
