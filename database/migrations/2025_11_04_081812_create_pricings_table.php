<?php

use App\Models\Package;
use App\Models\TourDate;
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
        Schema::create('pricings', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TourDate::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Package::class)->constrained()->cascadeOnDelete();
            $table->bigInteger('price')->unsigned();
            $table->char('currency', 3)->index();
            $table->bigInteger('price_in_irt')->unsigned()->nullable();
            $table->char('room_type', 2);
            $table->timestamps();
            $table->unique(['tour_date_id', 'package_id', 'room_type', 'currency']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};
