<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonaGruposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('persona_grupos', function (Blueprint $table) {
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('grupo_id')->constrained('grupos')->onDelete('cascade');
            $table->foreignId('rol_id')->constrained('roles')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();

            $table->primary(['persona_id', 'grupo_id'])->unique();  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('persona_grupos');
    }
}
