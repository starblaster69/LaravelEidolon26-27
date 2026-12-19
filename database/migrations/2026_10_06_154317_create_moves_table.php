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
        Schema::create('moves', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('prerequisite')->nullable();
            $table->text('description');

            //Filter fields
            $table->integer('tier'); //0=basic, 1=downtime, 2=starter, 3=advanced, 4=master
            $table->string('playbook')->nullable(); //drop the "the", so just "Vanguard" etc
            $table->integer('frequency'); // 0=no limit 1=per session 2=per uptime 3=once ever
            $table->string('stat')->nullable(); // pow/ele/gen/glam/biz

            $table->text('elaboration')->nullable(); //for basic moves only, and only used outside quick-reference contexts

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moves');
    }
};
