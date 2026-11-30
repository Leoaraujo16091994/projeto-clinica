@extends('layouts.layout')

<link href="{{ asset('/css/paciente.css') }}" rel="stylesheet" type="text/css">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 @section('tituloPagina', 'Editar Paciente') 
 
 @section('body')

<div id="toast-container" aria-live="polite" aria-atomic="true"></div>

<br>

<div class="formulario">

    <form id="formulario" name="formulario" method="POST" action="/paciente/{{$pacienteSelecionado[0]->id}}">
        @csrf @method('PUT')

        <div class="col-12">

            <div class="col-lg-6">
                <label for="nomeCompleto">Nome Completo</label>

                <input type="text" class="form-control" value="{{$pacienteSelecionado[0]->nome_completo}}" id="nomeCompleto" name="nomeCompleto">

                <br>
            </div>

            <div class="col-lg-2">
                <label for="diasDaSemana">Dias da Semana</label>

                <select class="form-select" id="diasDaSemana" name="diasDaSemana">
                    <option value="1" <?php echo $pacienteSelecionado[0]->dias_semana == "1" ? 'selected' : ''; ?> > Seg, Qua e Sex
                    </option>

                    <option value="2" <?php echo $pacienteSelecionado[0]->dias_semana == "2" ? 'selected' : ''; ?> > Ter, Qui e Sáb
                    </option>
                </select>
            </div>

            <div class="col-lg-2">
                <label for="turno">Turno</label>

                <select class="form-select" id="turno" name="turno">
                    <option value="1" <?php echo $pacienteSelecionado[0]->turno == "1" ? 'selected' : ''; ?> > Manhã
                    </option>

                    <option value="2" <?php echo $pacienteSelecionado[0]->turno == "2" ? 'selected' : ''; ?> > Tarde
                    </option>

                    <option value="3" <?php echo $pacienteSelecionado[0]->turno == "3" ? 'selected' : ''; ?> > Noite
                    </option>
                </select>
            </div>

            <div class="col-lg-2">
                <label for="sala">Sala</label>

                <select class="form-select" id="sala" name="sala">
                    <option value="1" <?php echo $pacienteSelecionado[0]->sala == "1" ? 'selected' : ''; ?> > Sala A
                    </option>

                    <option value="2" <?php echo $pacienteSelecionado[0]->sala == "2" ? 'selected' : ''; ?> > Sala B
                    </option>

                    <option value="3" <?php echo $pacienteSelecionado[0]->sala == "3" ? 'selected' : ''; ?> > Sala C
                    </option>

                    <option value="4" <?php echo $pacienteSelecionado[0]->sala == "4" ? 'selected' : ''; ?> > Sala D
                    </option>

                    <option value="5" <?php echo $pacienteSelecionado[0]->sala == "5" ? 'selected' : ''; ?> > Sala E
                    </option>

                    <option value="7" <?php echo $pacienteSelecionado[0]->sala == "7" ? 'selected' : ''; ?> > Sala F
                    </option>
                </select>
            </div>

        </div>

    </form>
</div>

<div class="btn-toolbar" role="toolbar">

    <div class="btn-group btn-group-sm me-2" role="group">
        <button type="button" class="btn btn-outline-success btn-lg" onclick="validarCamposFormularioCadastrar()">
            Salvar
        </button>
    </div>

    <div class="btn-group btn-group-sm me-2" role="group">
        <a href="/paciente" class="btn btn-outline-danger btn-lg">
            Cancelar
        </a>
    </div>

</div>
<!-- MODAL CONFIRMAÇÃO DE ATUALIZACAO DE PACIENTE-->
<div class="modal fade" id="modalConfirmacaoCadastro" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Tem certeza que deseja atualizar o paciente?
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="confirmarEdicaoPaciente()">
                    Confirmar
                </button>

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('js/paciente.js') }}"></script>


@endsection @section('extra_styles') 

@endsection