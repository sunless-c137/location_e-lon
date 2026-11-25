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
        Schema::create("reservation_option", function (Blueprint $table) {
            $table
                ->foreignId("reservation_id")
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId("option_id")->constrained()->cascadeOnDelete();
            $table->primary(["reservation_id", "option_id"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("reservation_option");
    }
};
