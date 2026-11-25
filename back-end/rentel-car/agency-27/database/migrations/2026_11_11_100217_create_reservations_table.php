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
        Schema::create("reservations", function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained()->cascadeOnDelete(); // the client
            $table->foreignId("vehicule_id")->constrained()->cascadeOnDelete();
            $table->date("date_debut");
            $table->date("date_fin");
            $table->string("lieu_depart");
            $table->string("lieu_retour");
            $table->decimal("prix_total", 10, 2)->default(0);
            $table->string("statut")->default("en_attente");
            $table->timestamps();
            $table->index(["vehicule_id", "date_debut", "date_fin"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("reservations");
    }
};
