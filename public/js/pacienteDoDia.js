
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


function validarPeriodoPdf() {
    const dataInicio = document.getElementById('dataInicioPdf').value;
    const dataFim = document.getElementById('dataFimPdf').value;
    const mensagem = document.getElementById('mensagemPeriodoPdf');

    mensagem.classList.add('d-none');
    mensagem.textContent = '';

    if (!dataInicio || !dataFim) {
        return true;
    }

    // Converte as datas para UTC para evitar problemas de fuso horário
    const inicio = new Date(dataInicio + 'T00:00:00Z');
    const fim = new Date(dataFim + 'T00:00:00Z');

    if (fim < inicio) {
        mensagem.textContent =
            'A data de fim não pode ser anterior à data de início.';

        mensagem.classList.remove('d-none');
        return false;
    }

    // Calcula o limite de um mês, considerando meses com
    // quantidades diferentes de dias.
    const ano = inicio.getUTCFullYear();
    const mes = inicio.getUTCMonth();
    const dia = inicio.getUTCDate();

    const ultimoDiaMesSeguinte = new Date(
        Date.UTC(ano, mes + 2, 0)
    ).getUTCDate();

    const diaLimite = Math.min(dia, ultimoDiaMesSeguinte);

    const limite = new Date(
        Date.UTC(ano, mes + 1, diaLimite)
    );

    // Um mês inclusivo: início + um mês - 1 dia
    limite.setUTCDate(limite.getUTCDate() - 1);

    if (fim > limite) {
        mensagem.textContent =
            'O período máximo permitido para gerar o PDF é de 1 mês. ' +
            'Por favor, selecione um período menor.';

        mensagem.classList.remove('d-none');
        return false;
    }

    return true;
}

function limparDatasPdf() {
    document.getElementById('dataInicioPdf').value = '';
    document.getElementById('dataFimPdf').value = '';

    const mensagem = document.getElementById('mensagemPeriodoPdf');
    mensagem.textContent = '';
    mensagem.classList.add('d-none');
}
