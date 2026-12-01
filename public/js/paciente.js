
/* =========================
   PESQUISAR PACIENTE
========================= */

function buscarPaciente() {

    var formulario = document.getElementById("formulario");

    formulario.method = "get";
    formulario.action = "/paciente";
    formulario.submit();
}


/* =========================
   VALIDAR CADASTRO / EDIÇÃO
========================= */

function validarCamposFormularioCadastrar() {

    var listaDeCamposInvalidos = [];

    var formulario = document.getElementById("formulario");

    var nome = formulario.nomeCompleto.value;
    var diasDaSemana = formulario.diasDaSemana.value;
    var turno = formulario.turno.value;
    var sala = formulario.sala.value;

    if (nome.trim() === "") {
        listaDeCamposInvalidos.push(
            "O campo Nome Completo é obrigatório"
        );
    }

    if (diasDaSemana === "") {
        listaDeCamposInvalidos.push(
            "O campo Dias da Semana é obrigatório"
        );
    }

    if (turno === "") {
        listaDeCamposInvalidos.push(
            "O campo Turno é obrigatório"
        );
    }

    if (sala === "") {
        listaDeCamposInvalidos.push(
            "O campo Sala é obrigatório"
        );
    }

    if (listaDeCamposInvalidos.length > 0) {
        alertDeErro(listaDeCamposInvalidos);
        return false;
    }

    abrirModalConfirmacaoCadastroPaciente();
}


/* =========================
   MODAL DE CONFIRMAÇÃO
========================= */

function abrirModalConfirmacaoCadastroPaciente() {

    abrirModal("modalConfirmacaoCadastro");
}


/* =========================
   CONFIRMAR CADASTRO
========================= */

function confirmarCadastro() {

    alertDeSucesso("Paciente cadastrado com sucesso!");

    setTimeout(function () {
        document.getElementById("formulario").submit();
    }, 1000);

    return true;
}


/* =========================
   CONFIRMAR EDIÇÃO
========================= */

function confirmarEdicaoPaciente() {

    alertDeSucesso("Paciente atualizado com sucesso!");

    setTimeout(function () {
        document.getElementById("formulario").submit();
    }, 1000);

    return true;
}


/* =========================
   EXCLUIR PACIENTE
========================= */

var idPacienteASerExcluido;


function abrirModalExcluirPaciente(idPaciente) {

    idPacienteASerExcluido = idPaciente;

    abrirModal("modalExcluirPaciente");
}


function excluirPaciente() {

    alertExclusaoDeSucesso();

    setTimeout(function () {

        var formulario = document.getElementById("formulario");
        var formularioExclusao = document.getElementById("formularioExclusao");

        var campos = [
            "nomeCompleto",
            "diasDaSemana",
            "turno",
            "sala"
        ];

        campos.forEach(function (id) {

            var campo = document.getElementById(id);

            if (campo && campo.form === formulario) {
                formularioExclusao.appendChild(campo);
            }
        });

        document.getElementById("idPacienteExcluido").value =
            idPacienteASerExcluido;

        formularioExclusao.action =
            "/paciente/" + idPacienteASerExcluido;

        formularioExclusao.submit();

    }, 1000);
}
