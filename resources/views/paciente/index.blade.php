
@extends('layouts.layout')

@section('tituloPagina', 'Pacientes')

@section('extra_styles')
    <link href="{{ asset('css/paciente.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('body')

<div class="formulario">
    <form id="formulario" name="formulario" method="POST" action="/paciente" onkeydown="return EnterKeyFilter(event);">
        @csrf

        <div class="col-12">
            <div class="col-lg-6">
                <label for="nomeCompleto">Nome Completo</label>
                <input type="text" class="form-control" value="{{ $requisicao->nomeCompleto }}" id="nomeCompleto" name="nomeCompleto">
                <br>
            </div>

            <div class="col-lg-2">
                <label for="diasDaSemana">Dias da Semana</label>
                <select class="form-select" id="diasDaSemana" name="diasDaSemana">
                    <option></option>
                    <option value="1" {{ $requisicao->diasDaSemana == "1" ? 'selected' : '' }}>Seg,Qua e Sex</option>
                    <option value="2" {{ $requisicao->diasDaSemana == "2" ? 'selected' : '' }}>Ter,Qui e Sáb</option>
                </select>
            </div>

            <div class="col-lg-2">
                <label for="turno">Turno</label>
                <select class="form-select" id="turno" name="turno">
                    <option></option>
                    <option value="1" {{ $requisicao->turno == "1" ? 'selected' : '' }}>Manhã</option>
                    <option value="2" {{ $requisicao->turno == "2" ? 'selected' : '' }}>Tarde</option>
                    <option value="3" {{ $requisicao->turno == "3" ? 'selected' : '' }}>Noite</option>
                </select>
            </div>

            <div class="col-lg-2">
                <label for="sala">Sala</label>
                <select class="form-select" id="sala" name="sala">
                    <option></option>
                    <option value="1" {{ $requisicao->sala == "1" ? 'selected' : '' }}>Sala A</option>
                    <option value="2" {{ $requisicao->sala == "2" ? 'selected' : '' }}>Sala B</option>
                    <option value="3" {{ $requisicao->sala == "3" ? 'selected' : '' }}>Sala C</option>
                    <option value="4" {{ $requisicao->sala == "4" ? 'selected' : '' }}>Sala D</option>
                    <option value="5" {{ $requisicao->sala == "5" ? 'selected' : '' }}>Sala E</option>
                    <option value="7" {{ $requisicao->sala == "7" ? 'selected' : '' }}>Sala F</option>
                </select>
            </div>
        </div>
    </form>
</div>

<div class="btn-toolbar" role="toolbar">
    <div class="btn-group btn-group-sm me-2" role="group">
        <button id="btnCadastrar" type="button" onclick="buscarPaciente()" class="btn btn-outline-primary btn-lg" alt="botaoPesquisar">
            Pesquisar
        </button>
    </div>

    <div class="btn-group btn-group-sm me-2" role="group">
        <button type="button" class="btn btn-outline-danger btn-lg" onclick="limparCampos()" alt="botaoLimpar">
            Limpar
        </button>
    </div>

    @if(Auth::user()->id == "6")
        <div class="btn-group btn-group-sm me-2" role="group">
            <button type="button" class="btn btn-outline-success btn-lg" onclick="validarCamposFormularioCadastrar()" alt="botaoCadastrar">
                Cadastrar
            </button>
        </div>
    @endif
</div>

<br>
<br>

<table id="lista-pacientes" class="table table-hover display">
    <thead>
        <tr>
            <th style="width:70%;">Nome Completo</th>
            <th style="width:20%;">Dias Da Semana</th>
            <th style="width:20%;">Turno</th>
            <th>Sala</th>
            <th>Opções</th>
        </tr>
    </thead>

    <tbody>
        @if(sizeof($pacientes) > 0)
            @foreach($pacientes as $paciente)
                <tr>
                    <td>{{ $paciente->nome_completo }}</td>

                    <td>
                        @if($paciente->dias_semana == 1)
                            Seg,Quar e Sex
                        @else
                            Ter,Qui e Sáb
                        @endif
                    </td>

                    <td>
                        @if($paciente->turno == 1)
                            Manhã
                        @elseif($paciente->turno == 2)
                            Tarde
                        @else
                            Noite
                        @endif
                    </td>

                    <td>
                        @switch($paciente->sala)
                            @case(1) A @break
                            @case(2) B @break
                            @case(3) C @break
                            @case(4) D @break
                            @case(5) E @break
                            @case(7) F @break
                        @endswitch
                    </td>

                    <td>
                        <div class="dropdown">
                            <a role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span aria-hidden="true" class="fa fa-ellipsis-v fa-2x fa-lg"></span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/paciente/{{ $paciente->id }}">
                                        <h2>Editar</h2>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" onclick="abrirModalExcluirPaciente({{ $paciente->id }})">
                                        <h2>Excluir</h2>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

<!-- MODAL DE CONFIRMAÇÃO DE CADASTRO -->
<div class="modal fade" id="modalConfirmacaoCadastro" tabindex="-1" aria-labelledby="modalConfirmacaoCadastroLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmacaoCadastroLabel">
                    Tem certeza que deseja cadastrar o paciente?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="confirmarCadastro()">Confirmar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

@if(sizeof($pacientes) > 0)
    <!-- MODAL DE EXCLUSÃO DE PACIENTE -->
    <div class="modal fade" id="modalExcluirPaciente" tabindex="-1" aria-labelledby="modalExcluirPacienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalExcluirPacienteLabel">
                        Tem certeza que deseja excluir o paciente?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="excluirPaciente()">Confirmar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
@endif

<form style="display:none" id="formularioExclusao" name="formularioExclusao" method="POST">
    @method('DELETE')
    @csrf
    <input type="hidden" id="idPacienteExcluido" name="idPacienteExcluido">
</form>

@endsection

@section('extra_scripts')
    <script src="{{ asset('js/paciente.js') }}"></script>
@endsection
