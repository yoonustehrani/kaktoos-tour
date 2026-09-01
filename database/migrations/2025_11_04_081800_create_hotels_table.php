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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Location::class)->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('name_fa');
            $table->char('grade', 2);
            /**
             * فقط صبحانه (BB)
             * Ultra All Inclusive (UALL)
             * دو وعده غذا (HB)
             * سه وعده غذا (FB)
             * All Inclusive (ALL)
             */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
