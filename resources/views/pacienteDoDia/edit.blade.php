
@extends('layouts.layout')

@section('tituloPagina', 'Editar Pacientes de Hoje')

@section('extra_styles')
    <link href="{{ asset('css/pacienteDoDia.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('body')

<div class="formulario">
    <form id="formularioEdicao" name="formularioEdicao" method="POST" action="/pacienteDoDia/{{ $pacienteSelecionado[0]->id }}" onkeydown="return EnterKeyFilter(event);">
        @csrf
        @method('PUT')

        <div class="col-12">

            <div class="col-lg-6">
                <label for="nomeCompleto">Nome Completo</label>
                <input type="text" class="form-control" value="{{ $pacienteSelecionado[0]->nome_completo }}" id="nomeCompleto" name="nomeCompleto" disabled>
            </div>

            <div class="col-lg-2">
                <label for="turno_do_dia">Turno</label>
                <select class="form-select" id="turno_do_dia" name="turno_do_dia">
                    <option value="1" {{ $pacienteSelecionado[0]->turno_do_dia == "1" ? 'selected' : '' }}>Manhã</option>
                    <option value="2" {{ $pacienteSelecionado[0]->turno_do_dia == "2" ? 'selected' : '' }}>Tarde</option>
                    <option value="3" {{ $pacienteSelecionado[0]->turno_do_dia == "3" ? 'selected' : '' }}>Noite</option>
                </select>
            </div>

            <div class="col-lg-2">
                <label for="sala_do_dia">Sala</label>
                <select class="form-select" id="sala_do_dia" name="sala_do_dia">
                    <option value="1" {{ $pacienteSelecionado[0]->sala_do_dia == "1" ? 'selected' : '' }}>Sala A</option>
                    <option value="2" {{ $pacienteSelecionado[0]->sala_do_dia == "2" ? 'selected' : '' }}>Sala B</option>
                    <option value="3" {{ $pacienteSelecionado[0]->sala_do_dia == "3" ? 'selected' : '' }}>Sala C</option>
                    <option value="4" {{ $pacienteSelecionado[0]->sala_do_dia == "4" ? 'selected' : '' }}>Sala D</option>
                    <option value="5" {{ $pacienteSelecionado[0]->sala_do_dia == "5" ? 'selected' : '' }}>Sala E</option>
                    <option value="7" {{ $pacienteSelecionado[0]->sala_do_dia == "7" ? 'selected' : '' }}>Sala F</option>
                </select>
                <br>
            </div>

            <div class="col-lg-6">
                <label for="observacao">Observação:</label>
                <input type="text" class="form-control" id="observacao" name="observacao">
            </div>

            <div class="col-lg-2">
                <label for="chegou">Chegou</label>
                <select class="form-select" id="chegou" name="chegou">
                    <option value="2" {{ $pacienteSelecionado[0]->chegou == "2" ? 'selected' : '' }}>Sim</option>
                    <option value="1" {{ $pacienteSelecionado[0]->chegou == "1" ? 'selected' : '' }}>Não</option>
                </select>
            </div>

            <div class="col-lg-2">
                <label for="chamado">Chamado</label>
                <select class="form-select" id="chamado" name="chamado">
                    <option value="2" {{ $pacienteSelecionado[0]->chamado == "2" ? 'selected' : '' }}>Sim</option>
                    <option value="1" {{ $pacienteSelecionado[0]->chamado == "1" ? 'selected' : '' }}>Não</option>
                </select>
            </div>

            <input type="hidden" value="true" id="pacienteAlterado" name="pacienteAlterado">

        </div>
    </form>
</div>

<div class="btn-toolbar" role="toolbar">
    <div class="btn-group btn-group-sm me-2" role="group">
        <button id="btnSalvar" type="button" onclick="alterarPaciente()" class="btn btn-outline-success btn-lg" alt="botaoSalvar">
            Salvar
        </button>
    </div>

    <div class="btn-group btn-group-sm me-2" role="group">
        <a href="/pacienteDoDia" class="btn btn-outline-danger btn-lg">
            Cancelar
        </a>
    </div>
</div>

@endsection

@section('extra_scripts')
    <script src="{{ asset('js/pacienteDoDia.js') }}"></script>
@endsection
