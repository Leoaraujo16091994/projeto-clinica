
/* =========================
   ABRIR MODAL BOOTSTRAP 5
========================= */

function abrirModal(idModal) {

    var elemento = document.getElementById(idModal);

    if (!elemento) {
        console.error("Modal não encontrado: " + idModal);
        return;
    }

    if (typeof bootstrap === "undefined" || !bootstrap.Modal) {
        console.error("Bootstrap Modal não está carregado.");
        return;
    }

    var modal = bootstrap.Modal.getOrCreateInstance(elemento);

    modal.show();
}


/* =========================
   MOSTRAR TOAST
========================= */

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

    var icone = document.createElement("div");
    icone.className = "toast-custom-icon";
    icone.textContent = icones[tipo] || "i";

    var conteudo = document.createElement("div");
    conteudo.className = "toast-custom-content";

    var tituloElemento = document.createElement("div");
    tituloElemento.className = "toast-custom-title";
    tituloElemento.textContent = titulo || "";

    var mensagemElemento = document.createElement("div");
    mensagemElemento.className = "toast-custom-message";

    if (Array.isArray(mensagem)) {

        mensagemElemento.textContent = mensagem
            .map(function (item) {
                return "• " + item;
            })
            .join("\n");

    } else {

        mensagemElemento.textContent = mensagem || "";
    }

    var botaoFechar = document.createElement("button");
    botaoFechar.type = "button";
    botaoFechar.className = "toast-custom-close";
    botaoFechar.innerHTML = "&times;";
    botaoFechar.setAttribute("aria-label", "Fechar alerta");

    var progresso = document.createElement("div");
    progresso.className = "toast-custom-progress";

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


/* =========================
   ALERTA DE ERRO
========================= */

function alertDeErro(mensagens) {

    if (Array.isArray(mensagens)) {

        mostrarToast(
            "error",
            "Erro ao efetuar cadastro",
            mensagens
        );

    } else {

        mostrarToast(
            "error",
            "Atenção",
            mensagens
        );
    }
}


/* =========================
   ALERTA DE SUCESSO
========================= */

function alertDeSucesso(mensagem) {

    mostrarToast(
        "success",
        "Sucesso!",
        mensagem || "Paciente cadastrado com sucesso!"
    );
}


/* =========================
   ALERTA DE EXCLUSÃO
========================= */

function alertExclusaoDeSucesso() {

    mostrarToast(
        "success",
        "Sucesso!",
        "Paciente excluído com sucesso."
    );
}


/* =========================
   LIMPAR CAMPOS
========================= */

function limparCampos() {

    var campos = [
        "nomeCompleto",
        "diasDaSemana",
        "turno",
        "sala"
    ];

    campos.forEach(function (id) {

        var campo = document.getElementById(id);

        if (campo) {
            campo.value = "";
        }
    });
}


/* =========================
   BLOQUEAR ENTER
========================= */

function EnterKeyFilter(event) {

    event = event || window.event;

    if (event && event.keyCode === 13) {
        event.preventDefault();
        event.returnValue = false;
        return false;
    }
}
