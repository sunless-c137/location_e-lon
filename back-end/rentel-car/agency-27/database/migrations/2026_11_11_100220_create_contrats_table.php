<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("contrats", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("reservation_id")
                ->unique()
                ->constrained()
                ->cascadeOnDelete();
            $table->unsignedInteger("km_depart")->default(0);
            $table->unsignedInteger("km_retour")->nullable();
            $table->string("etat_depart")->nullable();
            $table->string("etat_retour")->nullable();
            $table->decimal("caution", 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("contrats");
    }
};
