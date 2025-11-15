<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_encargado_id');
            $table->foreign('user_encargado_id')->references('id')->on('users');

            $table->string('nombreproyecto');

            $table->unsignedBigInteger('areaproyecto_id');
            $table->foreign('areaproyecto_id')->references('id')->on('areas');

            $table->string('requerimientoproyecto');
            $table->string('archivorequerimientoproyecto')->nullable();

            $table->date('fechainicioproyecto');
            $table->string('certificadoproyecto');
            $table->string('archivocertificadoproyecto')->nullable();

            $table->string('certificadopoa');
            $table->string('archivocertificadopoa')->nullable();

            $table->string('cetificadobodega');
            $table->string('archivocetificadobodega')->nullable();

            $table->string('estudiodemercado');
            $table->string('archivoestudiodemercado')->nullable();

            $table->string('tdrespecificaciones');
            $table->string('archivotdrespecificaciones')->nullable();

            $table->string('registrodecompras');
            $table->string('archivoregistrodecompras')->nullable();

            $table->string('ordendecompra');
            $table->string('archivoordendecompra')->nullable();

            $table->string('user_administrador_id');
            $table->string('registrodebodega');
            $table->string('archivoregistrodebodega')->nullable();

            $table->string('informedepago');
            $table->string('archivoinformedepago')->nullable();

            $table->string('estadodepago');
            $table->integer('avanceproyecto')->nullable();
            $table->string('estado');
            $table->float('costototalproyecto');
            $table->date('fechafinalproyecto');
            $table->string('estadoavance');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proyectos');
    }
};
