<?php

use App\Models\User;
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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('availability'); //setting for if the character is searchable. "public" "private" or "hidden". hidden == private, except it is accessible by others with a share link.

            $table->string('playbook'); //omit the "the". so just "Vanguard" or "Virtuoso"
            $table->string('characterName');
            $table->string('eidolonName');
            $table->string('blanks')->nullable(); // what goes inside the blanks in the ability phrase, multi-blanks seperated with a --. nullable in case of wildcard or veteran.

            $table->string('creationQuestion');
            $table->string('classFeats')->nullable(); //stringified array, pipe seperated (--). Veteran's old playbook goes here
            $table->integer('level');

            $table->integer('pow');
            $table->integer('ele');
            $table->integer('gen');
            $table->integer('glam');
            $table->integer('biz');

            $table->string('resonantCard'); //use the card titles As Written and capitalised.
            $table->string('dissonantCard');

            $table->string('chosenAdvanced'); //stringified array, contains move names, pipe seperated (--).
            $table->string('chosenMaster')->nullable(); //ditto

            $table->text('characterBio')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
