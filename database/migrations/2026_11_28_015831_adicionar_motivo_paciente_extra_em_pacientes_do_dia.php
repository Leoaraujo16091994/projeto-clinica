<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AdicionarMotivoPacienteExtraEmPacientesDoDia extends Migration
{
    public function up()
    {
        Schema::table('pacientes_do_dia', function (Blueprint $table) {
            $table->tinyInteger('motivo_paciente_extra')
                  ->nullable()
                  ->after('turno_do_dia');
        });
    }

    public function down()
    {
        Schema::table('pacientes_do_dia', function (Blueprint $table) {
            $table->dropColumn('motivo_paciente_extra');
        });
    }
}