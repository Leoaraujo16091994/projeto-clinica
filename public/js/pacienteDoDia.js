
/* =========================
   PACIENTE SELECIONADO
========================= */

var pacienteSelecionadoChegada;
var pacienteSelecionadoChamada;
var idPacienteASerExcluido;


/* =========================
   PESQUISAR PACIENTES DO DIA
========================= */

function buscarPaciente() {

    var formulario = document.getElementById("formulario");

    formulario.method = "get";
    formulario.action = "/pacienteDoDia";
    formulario.submit();
}


/* =========================
   MODAIS
========================= */

function abrirModalConfirmacaoCadastroPaciente() {
    abrirModal("modalConfirmacaoCadastro");
}


function abrirModalChamadaAcompanhante(paciente) {

    pacienteSelecionadoChamada = paciente;

    abrirModal("modalChamadaAcompanhante");
}


function abrirModalInformarChegadaPaciente(paciente) {

    pacienteSelecionadoChegada = paciente;

    abrirModal("modalChegada");
}


function abrirModalChamadaPaciente(paciente) {

    pacienteSelecionadoChamada = paciente;

    abrirModal("modalChamada");
}


function abrirModalChamadaPacienteNovamente(paciente) {

    pacienteSelecionadoChamada = paciente;

    abrirModal("modalChamadaNovamente");
}


function abrirModalPacienteExtra() {

    $.ajax({
        url: "/todosPacientes",
        type: "get",

        success: function (retorno) {

            $("#listaPacienteExtra").fadeIn();
            $("#listaPacienteExtra").html(retorno);
        },

        error: function (xhr) {

            console.error(
                "Erro ao carregar pacientes.",
                xhr.responseText
            );
        }
    });

    abrirModal("modalPacienteExtra");
}


/* =========================
   CONFIRMAR CADASTRO
========================= */

function confirmarCadastro() {

    alertDeSucesso();

    setTimeout(function () {
        document.getElementById("formulario").submit();
    }, 1000);

    return true;
}


/* =========================
   INFORMAR CHEGADA
========================= */

function informaChegadaPaciente() {

    var formulario = document.getElementById("formularioChegada");

    formulario.action =
        "/pacienteDoDia/" + pacienteSelecionadoChegada.id;

    formulario.submit();
}


/* =========================
   CHAMAR PACIENTE
========================= */

function chamarPaciente() {

    var formulario = document.getElementById("formularioChamada");

    formulario.action =
        "/pacienteDoDia/" + pacienteSelecionadoChamada.id;

    formulario.submit();
}


/* =========================
   CHAMAR NOVAMENTE
========================= */

function chamarPacienteNovamente() {

    var formulario = document.getElementById("formularioChamada");

    formulario.action =
        "/chamarNovamente/" + pacienteSelecionadoChamada.id;

    formulario.submit();
}


/* =========================
   CHAMAR ACOMPANHANTE
========================= */

function chamarAcompanhante() {

    var formulario = document.getElementById("formularioChamada");

    formulario.action =
        "/chamarAcompanhante/" + pacienteSelecionadoChamada.id;

    formulario.submit();
}


/* =========================
   ALTERAR PACIENTE DO DIA
========================= */

function alterarPaciente() {

    document.getElementById("formularioEdicao").submit();
}


/* =========================
   EXCLUIR PACIENTE DO DIA
========================= */

function abrirModalExcluirPacienteDoDia(idPaciente) {

    idPacienteASerExcluido = idPaciente;

    abrirModal("modalExcluirPacienteDoDia");
}


function excluirPacienteDoDia() {

    alertExclusaoDeSucesso();

    setTimeout(function () {

        var formularioExclusao =
            document.getElementById("formularioExclusao");

        document.getElementById("idPacienteExcluido").value =
            idPacienteASerExcluido;

        formularioExclusao.action =
            "/pacienteDoDia/" + idPacienteASerExcluido;

        formularioExclusao.submit();

    }, 1000);
}


/* =========================
   ADICIONAR PACIENTE EXTRA
========================= */

function adicionarPacienteExtra() {

    var listaDeCamposInvalidos = [];

    var formulario = document.getElementById("formularioPacienteExtra");

    var nome = formulario.paciente.value;
    var sala = formulario.salaPacienteExtra.value;
    var turno = formulario.turnoPacienteExtra.value;
    var motivo = formulario.motivoPacienteExtra.value;

    if (nome === "") {
        listaDeCamposInvalidos.push(
            "É necessário selecionar um paciente"
        );
    }

    if (sala === "") {
        listaDeCamposInvalidos.push(
            "É necessário selecionar uma sala"
        );
    }

    if (turno === "") {
        listaDeCamposInvalidos.push(
            "É necessário selecionar um turno"
        );
    }

    if (motivo === "" || motivo === null) {
        listaDeCamposInvalidos.push(
            "É necessário selecionar um motivo"
        );
    }

    if (listaDeCamposInvalidos.length > 0) {

        alertDeErro(listaDeCamposInvalidos);
        return false;
    }

    alertDeSucesso("Paciente incluído com sucesso!");

    setTimeout(function () {
        formulario.submit();
    }, 1000);

    return true;
}


/* =========================
   GERAR PDF
========================= */

function abrirModalPdf() {

    abrirModal("modalPdf");
}


function validarPeriodoPdf() {

    var dataInicio = document.getElementById("dataInicioPdf").value;
    var dataFim = document.getElementById("dataFimPdf").value;

    if (dataInicio === "" || dataFim === "") {

        alertDeErro(
            "Informe a data de início e a data de fim."
        );

        return false;
    }

    if (dataInicio > dataFim) {

        alertDeErro(
            "A data de início não pode ser maior que a data de fim."
        );

        return false;
    }

    return true;
}


function limparDatasPdf() {

    document.getElementById("dataInicioPdf").value = "";
    document.getElementById("dataFimPdf").value = "";
}
