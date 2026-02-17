<?php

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
        Schema::create('instalment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignIdFor(TravelAgency::class)->nullable()->index()->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(false);
            $table->bigInteger('down_payment_amount')->unsigned();
            $table->enum('amount_type', ['%', '$']);
            $table->string('min_installments');
            $table->string('max_installments');
            $table->text('description');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instalment_plans');
    }
};
