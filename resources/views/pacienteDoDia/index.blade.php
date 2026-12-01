
@extends('layouts.layout')

@section('tituloPagina', 'Pacientes de Hoje')

@section('extra_styles')
    <link href="{{ asset('css/pacienteDoDia.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('body')

<div class="formulario">
    <form id="formulario" name="formulario" method="POST" action="/pacienteDoDia" onkeydown="return EnterKeyFilter(event);">
        @csrf

        <div class="col-12">

            @if(Auth::user()->id == "6")
                <div class="col-lg-6">
                    <label for="nomeCompleto">Nome Completo</label>
                    <input type="text" class="form-control" value="{{ $requisicao->nomeCompleto }}" id="nomeCompleto" name="nomeCompleto">
                    <br>
                </div>
            @endif

            <div class="col-lg-2">
                <label for="turno">Turno</label>
                <select class="form-select" id="turno" name="turno">
                    <option></option>
                    <option value="1" {{ $requisicao->turno == "1" ? 'selected' : '' }}>Manhã</option>
                    <option value="2" {{ $requisicao->turno == "2" ? 'selected' : '' }}>Tarde</option>
                    <option value="3" {{ $requisicao->turno == "3" ? 'selected' : '' }}>Noite</option>
                </select>
            </div>

            @if(Auth::user()->id == "6")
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
            @endif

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

    <div class="btn-group btn-group-sm me-2" role="group">
        <button id="btnPacienteExtra" type="button" onclick="abrirModalPacienteExtra()" class="btn btn-outline-success btn-lg" alt="botaoPacienteExtra">
            Incluir Paciente
        </button>
    </div>

    @if(Auth::user()->id == "6")
        <div class="btn-group btn-group-sm me-2" role="group">
            <button type="button" class="btn btn-outline-dark btn-lg" onclick="abrirModalPdf()">
                Imprimir PDF
            </button>
        </div>
    @endif
</div>

<br>
<br>

<table id="lista-pacientes-hoje" class="table table-hover display">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nome Completo</th>
            <th>Chegada</th>
            <th>Chamada</th>
            <th>Observação</th>
            <th>Opções</th>
        </tr>
    </thead>

    <tbody>
        @if(sizeof($pacientesDoDia) > 0)
            @foreach($pacientesDoDia as $paciente)
                <tr>
                    <td></td>

                    <td>{{ $paciente->nome_completo }}</td>

                    @if($paciente->chegou == "1")
                        <td>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick='abrirModalInformarChegadaPaciente(@json($paciente))'>
                                Não Chegou
                            </button>
                        </td>
                    @else
                        <td>
                            <button type="button" class="btn btn-outline-success btn-sm" disabled>
                                Chegou
                            </button>
                        </td>
                    @endif

                    @if($paciente->chamado == "1")
                        <td>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick='abrirModalChamadaPaciente(@json($paciente))'>
                                Não Chamado
                            </button>
                        </td>
                    @else
                        <td>
                            <button type="button" class="btn btn-outline-success btn-sm" disabled>
                                Chamado
                            </button>
                        </td>
                    @endif

                    <td id="colunaObservacao">{{ $paciente->observacao }}</td>

                    @if($paciente->chamado == "1")
                        <td>
                            <div class="dropdown">
                                <a role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span aria-hidden="true" class="fa fa-ellipsis-v fa-2x fa-lg"></span>
                                </a>

                                <ul class="dropdown-menu">
                                    @if(Auth::user()->id == "6")
                                        <li>
                                            <a class="dropdown-item" href="/pacienteDoDia/{{ $paciente->id }}">
                                                <h2>Editar</h2>
                                            </a>
                                        </li>
                                    @endif

                                    <li>
                                        <a class="dropdown-item" onclick="abrirModalExcluirPacienteDoDia({{ $paciente->id }})">
                                            <h2>Excluir</h2>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    @else
                        <td>
                            <div class="dropdown">
                                <a role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span aria-hidden="true" class="fa fa-ellipsis-v fa-2x fa-lg"></span>
                                </a>

                                <ul class="dropdown-menu">
                                    @if(Auth::user()->id == "6")
                                        <li>
                                            <a class="dropdown-item" href="/pacienteDoDia/{{ $paciente->id }}">
                                                <h2>Editar</h2>
                                            </a>
                                        </li>
                                    @endif

                                    <li>
                                        <a class="dropdown-item" onclick='abrirModalChamadaPacienteNovamente(@json($paciente))'>
                                            <h2>Chamar Novamente</h2>
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" onclick='abrirModalChamadaAcompanhante(@json($paciente))'>
                                            <h2>Chamar Acompanhante</h2>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

<!-- FORMULÁRIO DE EXCLUSÃO -->
<form id="formularioExclusao" name="formularioExclusao" method="POST">
    @method('DELETE')
    @csrf
    <input type="hidden" id="idPacienteExcluido" name="idPacienteExcluido">
</form>

<!-- MODAL DE PACIENTE EXTRA -->
<div class="modal fade" id="modalPacienteExtra" tabindex="-1" aria-labelledby="modalPacienteExtraLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPacienteExtraLabel">
                    Qual o paciente você deseja adicionar hoje?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="formularioPacienteExtra" name="formularioPacienteExtra" method="POST" action="/pacienteExtra">
                    @csrf

                    <div class="mb-3">
                        <label for="listaPacienteExtra">Nome do Paciente:</label>
                        <select id="listaPacienteExtra" name="paciente" class="form-select" size="10">
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="salaPacienteExtra">Sala:</label>
                        <select class="form-select" id="salaPacienteExtra" name="salaPacienteExtra">
                            <option></option>
                            <option value="1">Sala A</option>
                            <option value="2">Sala B</option>
                            <option value="3">Sala C</option>
                            <option value="4">Sala D</option>
                            <option value="5">Sala E</option>
                            <option value="7">Sala F</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="turnoPacienteExtra">Turno</label>
                        <select class="form-select" id="turnoPacienteExtra" name="turnoPacienteExtra">
                            <option></option>
                            <option value="1">Manhã</option>
                            <option value="2">Tarde</option>
                            <option value="3">Noite</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="motivoPacienteExtra" class="col-form-label">Motivo</label>
                        <select class="form-select" id="motivoPacienteExtra" name="motivoPacienteExtra" required>
                            <option value="">Selecione o motivo</option>
                            <option value="1">Troca</option>
                            <option value="2">Extra</option>
                        </select>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="adicionarPacienteExtra()">Confirmar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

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

<!-- MODAL DE CHEGADA DO PACIENTE -->
<div class="modal fade" id="modalChegada" tabindex="-1" aria-labelledby="modalChegadaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalChegadaLabel">
                    Tem certeza que deseja informar chegada do paciente?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="formularioChegada" name="formularioChegada" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                        <label for="observacao" class="col-form-label">Observação:</label>
                        <input type="text" class="form-control" id="observacao" name="observacao">
                    </div>

                    <input type="hidden" value="true" id="chegadaPaciente" name="chegadaPaciente">
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="informaChegadaPaciente()">Confirmar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE FILTRO DO PDF -->
<div class="modal fade" id="modalPdf" tabindex="-1"
     aria-labelledby="modalPdfLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalPdfLabel">
                    Gerar relatório de pacientes
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <!-- Mensagem de validação -->
                <div id="mensagemPeriodoPdf"
                     class="alert alert-danger d-none"
                     role="alert">
                </div>

                <form id="formularioPdf"
                      method="GET"
                      action="{{ route('pacienteDoDia.pdf') }}"
                      target="_blank"
                      onsubmit="return validarPeriodoPdf()">

                    <div class="mb-3">
                        <label for="dataInicioPdf" class="form-label">
                            Data de início
                        </label>

                        <input type="date"
                               class="form-control"
                               id="dataInicioPdf"
                               name="dataInicio"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="dataFimPdf" class="form-label">
                            Data de fim
                        </label>

                        <input type="date"
                               class="form-control"
                               id="dataFimPdf"
                               name="dataFim"
                               required>
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                                onclick="limparDatasPdf()">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Gerar PDF
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>


@if(count($pacientesDoDia) > 0)

    <!-- MODAL DE CHAMADA DO PACIENTE -->
    <div class="modal fade" id="modalChamada" tabindex="-1" aria-labelledby="modalChamadaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalChamadaLabel">
                        Tem certeza que deseja chamar o paciente?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-footer">
                    <form id="formularioChamada" name="formularioChamada" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" value="true" id="chamadaPaciente" name="chamadaPaciente">

                        <button type="button" class="btn btn-primary" onclick="chamarPaciente()">Confirmar</button>
                    </form>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE CHAMADA NOVAMENTE -->
    <div class="modal fade" id="modalChamadaNovamente" tabindex="-1" aria-labelledby="modalChamadaNovamenteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalChamadaNovamenteLabel">
                        Tem certeza que deseja chamar o paciente novamente?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="chamarPacienteNovamente()">Confirmar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE CHAMADA DO ACOMPANHANTE -->
    <div class="modal fade" id="modalChamadaAcompanhante" tabindex="-1" aria-labelledby="modalChamadaAcompanhanteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalChamadaAcompanhanteLabel">
                        Tem certeza que deseja chamar o acompanhante do paciente?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="chamarAcompanhante()">Confirmar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE EXCLUSÃO DO PACIENTE DO DIA -->
    <div class="modal fade" id="modalExcluirPacienteDoDia" tabindex="-1" aria-labelledby="modalExcluirPacienteDoDiaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalExcluirPacienteDoDiaLabel">
                        Tem certeza que deseja excluir o paciente HOJE?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="excluirPacienteDoDia()">Confirmar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

@endif

@endsection

@section('extra_scripts')
    <script src="{{ asset('js/pacienteDoDia.js') }}"></script>

    @if(Session::has('errors'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                alertDeErro(["O paciente já está cadastrado para hoje"]);
            });
        </script>
    @endif
@endsection
