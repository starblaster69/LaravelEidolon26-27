<?php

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
        Schema::create('playbooks', function (Blueprint $table) {
            $table->string('name')->unique(); //omit the "the". so just "Vanguard" or "Virtuoso"
            $table->string('phrase');
            $table->string('range')->nullable();

            $table->text('intro');
            $table->text('atCreation');
            $table->string('classFeats')->nullable(); //other features, like Nav's expertise or Beasts Desires and Qualities.
            // formatted like array stringified, containing feature names.

            $table->integer('pow');
            $table->integer('ele');
            $table->integer('gen');
            $table->integer('glam');
            $table->integer('biz');

            $table->string('resonant');
            $table->string('dissonant')->nullable();

            $table->string('startMoves');  //an array stringified, containing move names.
            $table->string('advMoves');    //ditto
            $table->string('masterMoves'); //ditto

            $table->text('about');
            $table->text('examples')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playbooks');
    }
};
