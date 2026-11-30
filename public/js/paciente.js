
function buscarPaciente() {
    formulario.method = "get";
    formulario.action = "paciente";
    formulario.submit();
}


// =========================
// VALIDAR CADASTRO / EDIÇÃO
// =========================

function validarCamposFormularioCadastrar() {

    var listaDeCamposInvalidos = [];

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


// =========================
// MODAL DE CADASTRO / EDIÇÃO
// =========================

// =========================
// MODAL DE CONFIRMAÇÃO
// BOOTSTRAP 5
// =========================

function abrirModalConfirmacaoCadastroPaciente() {

    var modalElemento = document.getElementById("modalConfirmacaoCadastro");

    if (!modalElemento) {
        console.error("Modal de confirmação não encontrado.");
        return;
    }

    if (typeof bootstrap === "undefined" || !bootstrap.Modal) {
        console.error("Bootstrap Modal não está carregado.");
        return;
    }

    var modal = bootstrap.Modal.getOrCreateInstance(modalElemento);

    modal.show();
}


// =========================
// MOSTRAR TOAST
// =========================

function mostrarToast(tipo, titulo, mensagem) {

    var container = document.getElementById("toast-container");

    if (!container) {
        console.error("Container de toast não encontrado.");
        return;
    }

    var icones = {
        error: "✕",
        success: "✓",
        warning: "!",
        info: "i"
    };

    var toast = document.createElement("div");

    toast.className = "toast-custom " + tipo;

    // Ícone
    var icone = document.createElement("div");
    icone.className = "toast-custom-icon";
    icone.textContent = icones[tipo] || "i";

    // Conteúdo
    var conteudo = document.createElement("div");
    conteudo.className = "toast-custom-content";

    // Título
    var tituloElemento = document.createElement("div");
    tituloElemento.className = "toast-custom-title";
    tituloElemento.textContent = titulo;

    // Mensagem
    var mensagemElemento = document.createElement("div");
    mensagemElemento.className = "toast-custom-message";

    // Se receber lista, cada mensagem fica em uma linha
    if (Array.isArray(mensagem)) {
        mensagemElemento.textContent = mensagem.join("\n");
    } else {
        mensagemElemento.textContent = mensagem || "";
    }

    // Botão fechar
    var botaoFechar = document.createElement("button");
    botaoFechar.type = "button";
    botaoFechar.className = "toast-custom-close";
    botaoFechar.innerHTML = "&times;";
    botaoFechar.setAttribute("aria-label", "Fechar alerta");

    // Barra de tempo
    var progresso = document.createElement("div");
    progresso.className = "toast-custom-progress";

    // Montagem
    conteudo.appendChild(tituloElemento);
    conteudo.appendChild(mensagemElemento);

    toast.appendChild(icone);
    toast.appendChild(conteudo);
    toast.appendChild(botaoFechar);
    toast.appendChild(progresso);

    container.appendChild(toast);

    var timer;

    function removerToast() {

        if (toast.classList.contains("removendo")) {
            return;
        }

        clearTimeout(timer);

        toast.classList.add("removendo");

        setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }

    botaoFechar.addEventListener("click", removerToast);

    timer = setTimeout(removerToast, 5000);
}


// =========================
// TOAST DE ERRO
// =========================

function alertDeErro(listaDeCamposInvalidos) {

    var mensagem;

    if (Array.isArray(listaDeCamposInvalidos)) {

        mensagem = listaDeCamposInvalidos
            .map(function (item) {
                return "• " + item;
            })
            .join("\n");

    } else {

        mensagem = listaDeCamposInvalidos;
    }

    mostrarToast(
        "error",
        "Erro ao efetuar cadastro",
        mensagem
    );
}


// =========================
// TOAST DE SUCESSO
// CADASTRO
// =========================

function alertDeSucesso() {

    mostrarToast(
        "success",
        "Sucesso!",
        "Paciente cadastrado com sucesso!"
    );
}


// =========================
// CONFIRMAR CADASTRO
// =========================

function confirmarCadastro() {

    alertDeSucesso();

    setTimeout(function () {
        document.formulario.submit();
    }, 1000);

    return true;
}


// =========================
// CONFIRMAR EDIÇÃO
// =========================

function confirmarEdicaoPaciente() {

    mostrarToast(
        "success",
        "Sucesso!",
        "Paciente atualizado com sucesso!"
    );

    setTimeout(function () {
        document.formulario.submit();
    }, 1000);

    return true;
}


// =========================
// LIMPAR CAMPOS
// =========================

function limparCampos() {

    document.getElementById("nomeCompleto").value = "";
    document.getElementById("diasDaSemana").value = "";
    document.getElementById("turno").value = "";
    document.getElementById("sala").value = "";
}


// =========================
// EXCLUIR PACIENTE
// =========================

var idPacienteASerExcluido;


function abrirModalExcluirPaciente(idPaciente) {

    idPacienteASerExcluido = idPaciente;

    $('#modalExcluirPaciente').modal('show');
}


function excluirPaciente() {

    alertExclusaoDeSucesso();

    setTimeout(function () {

        formularioExclusao.appendChild(
            document.getElementById("nomeCompleto")
        );

        formularioExclusao.appendChild(
            document.getElementById("diasDaSemana")
        );

        formularioExclusao.appendChild(
            document.getElementById("turno")
        );

        formularioExclusao.appendChild(
            document.getElementById("sala")
        );

        document.getElementById("idPacienteExcluido").value =
            idPacienteASerExcluido;

        formularioExclusao.setAttribute("action", "");

        formularioExclusao.action =
            "paciente/" + idPacienteASerExcluido;

        formularioExclusao.submit();

    }, 1000);
}


// =========================
// TOAST DE EXCLUSÃO
// =========================

function alertExclusaoDeSucesso() {

    mostrarToast(
        "success",
        "Sucesso!",
        "Paciente excluído com sucesso."
    );
}


// =========================
// BLOQUEAR ENTER
// =========================

function EnterKeyFilter(event) {

    event = event || window.event;

    if (event.keyCode === 13) {
        event.preventDefault();
        event.returnValue = false;
        return false;
    }
}
