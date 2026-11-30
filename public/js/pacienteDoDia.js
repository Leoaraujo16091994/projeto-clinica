
var pacienteSelecionadoChegada ;
var pacienteSelecionadoChamada;


function buscarPaciente(){
    formulario = formulario;
    formulario.method = "get";
    formulario.action = "pacienteDoDia";
    formulario.submit();
 }

 //BOTAO LIMPAR CAMPOS
 function limparCampos(){
    var nome = document.getElementById("nomeCompleto");
    var diasDaSemana = document.getElementById("diasDaSemana");
    var turno = document.getElementById("turno");
    var sala = document.getElementById("sala"); 

    nome ? document.getElementById("nomeCompleto").value = "":null;
    diasDaSemana ? document.getElementById("diasDaSemana").value = "":null;
    turno ? document.getElementById("turno").value = "":null;
    sala ? document.getElementById("sala").value = "":null;
}



// MODALS
function abrirModalChamadaAcompanhante(paciente){
    this.pacienteSelecionadoChamada = paciente
    $('#modalChamadaAcompanhante').modal('show');
}
function abrirModalConfirmacaoCadastroPaciente (){
    $('#modalConfirmacaoCadastro').modal('show');
}

function abrirModalInformarChegadaPaciente (paciente){
    this.pacienteSelecionadoChegada = paciente;
    $('#modalChegada').modal('show');
}

function abrirModalChamadaPaciente (paciente){
    this.pacienteSelecionadoChamada = paciente
    $('#modalChamada').modal('show');
}

function abrirModalChamadaPacienteNovamente(paciente){
    this.pacienteSelecionadoChamada = paciente
    $('#modalChamadaNovamente').modal('show');
}


function abrirModalPacienteExtra (){
    var _token = $('input[name="_token"]').val();
        $.ajax({
            url: '/todosPacientes',
            type: 'get',
            success: function (retorno) {
                $('#listaPacienteExtra').fadeIn();  
                $('#listaPacienteExtra').html(retorno);
        
            }, error: function () {
                console.log(erro, er);
            }
         });
    $('#modalPacienteExtra').modal('show');
}


 // ALERTS - TOAST PERSONALIZADO

function mostrarToast(tipo, titulo, mensagem) {

    var container = document.getElementById('toast-container');

    if (!container) {
        console.error('Container de toast não encontrado.');
        return;
    }

    var icones = {
        error: '✕',
        success: '✓',
        warning: '!',
        info: 'i'
    };

    var toast = document.createElement('div');
    toast.className = 'toast-custom ' + tipo;

    var icone = document.createElement('div');
    icone.className = 'toast-custom-icon';
    icone.textContent = icones[tipo] || 'i';

    var conteudo = document.createElement('div');
    conteudo.className = 'toast-custom-content';

    var tituloElemento = document.createElement('div');
    tituloElemento.className = 'toast-custom-title';
    tituloElemento.textContent = titulo;

    var mensagemElemento = document.createElement('div');
    mensagemElemento.className = 'toast-custom-message';

    // Aceita uma mensagem ou uma lista de mensagens
    if (Array.isArray(mensagem)) {

        mensagem.forEach(function (texto) {
            var linha = document.createElement('div');
            linha.textContent = texto;
            mensagemElemento.appendChild(linha);
        });

    } else {
        mensagemElemento.textContent = mensagem || '';
    }

    var botaoFechar = document.createElement('button');
    botaoFechar.type = 'button';
    botaoFechar.className = 'toast-custom-close';
    botaoFechar.innerHTML = '&times;';
    botaoFechar.setAttribute('aria-label', 'Fechar alerta');

    var progresso = document.createElement('div');
    progresso.className = 'toast-custom-progress';

    conteudo.appendChild(tituloElemento);
    conteudo.appendChild(mensagemElemento);

    toast.appendChild(icone);
    toast.appendChild(conteudo);
    toast.appendChild(botaoFechar);
    toast.appendChild(progresso);

    container.appendChild(toast);

    var timer;

    function removerToast() {

        clearTimeout(timer);

        toast.classList.add('removendo');

        setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }

    botaoFechar.addEventListener('click', removerToast);

    timer = setTimeout(removerToast, 5000);
}


// ALERTA DE ERRO
function alertDeErro(mensagens) {

    // Se recebeu uma lista, são erros de validação do cadastro
    if (Array.isArray(mensagens)) {

        var mensagemFormatada = mensagens
            .map(function(mensagem) {
                return "• " + mensagem;
            })
            .join("\n");

        mostrarToast(
            'error',
            'Erro ao efetuar cadastro',
            mensagemFormatada
        );

    } else {

        // Se recebeu uma mensagem única, exibe diretamente
        mostrarToast(
            'error',
            'Atenção',
            mensagens
        );
    }
}


// ALERTA DE SUCESSO
function alertDeSucesso() {

    mostrarToast(
        'success',
        'Sucesso!',
        'Paciente cadastrado com sucesso.'
    );
}


// ALERTA DE EXCLUSÃO
function alertExclusaoDeSucesso() {

    mostrarToast(
        'success',
        'Paciente excluído',
        'Paciente excluído com sucesso.'
    );
}



function confirmarCadastro(){
    alertDeSucesso();
    setTimeout(
        function(){
            document.formulario.submit();}, 1000);
    return true;
}




//FORMS
function informaChegadaPaciente(){
    document.getElementById("formularioChegada").setAttribute("action", "/pacienteDoDia/" + pacienteSelecionadoChegada.id);
    document.formularioChegada.submit();
}

function chamarPaciente(){
    document.getElementById("formularioChamada").setAttribute("action", "/pacienteDoDia/" + pacienteSelecionadoChamada.id);
    document.formularioChamada.submit();
}


function chamarPacienteNovamente(){
    document.getElementById("formularioChamada").setAttribute("action", "/chamarNovamente/" + pacienteSelecionadoChamada.id);
    document.formularioChamada.submit();
}

function chamarAcompanhante(){
    document.getElementById("formularioChamada").setAttribute("action", "/chamarAcompanhante/" + pacienteSelecionadoChamada.id);
    document.formularioChamada.submit();
}

function alterarPaciente(){
    document.formularioEdicao.submit();
}



//EVITAR O BOTAO ENTER
function EnterKeyFilter()
 {  
   if (window.event.keyCode == 13)
   {   
       event.returnValue=false;
       event.cancel = true;
   }
 }

 var idPacienteASerExcluido ;


 function abrirModalExcluirPacienteDoDia(idPaciente){
 
     idPacienteASerExcluido = idPaciente;
     $('#modalExcluirPacienteDoDia').modal('show');
 }
 
 
 function excluirPacienteDoDia(){
 
    alertExclusaoDeSucesso();
 
     setTimeout(
         function(){
             
             document.getElementById("idPacienteExcluido").value = idPacienteASerExcluido;
            
             formularioExclusao.setAttribute("action","");
             formularioExclusao.action = "pacienteDoDia/"+idPacienteASerExcluido ;
             formularioExclusao.submit();
         }, 1000);
 }
    
 function alertExclusaoDeSucesso(){
     document.getElementById('alert-exclusao-success').style.display = 'block';
     
     setTimeout(
         function(){
                 document.getElementById('alert-success').style.display = 'none'}, 2000);
 }
 

 
function adicionarPacienteExtra() {

    var listaDeCamposInvalidos = [];

    var nome = formularioPacienteExtra.paciente.value;
    var sala = formularioPacienteExtra.salaPacienteExtra.value;
    var turno = formularioPacienteExtra.turnoPacienteExtra.value;
    var motivo = formularioPacienteExtra.motivoPacienteExtra.value;

    if (nome == "") {
        listaDeCamposInvalidos.push("É necessário selecionar um paciente");
    }

    if (sala == "") {
        listaDeCamposInvalidos.push("É necessário selecionar uma sala");
    }

    if (turno == "") {
        listaDeCamposInvalidos.push("É necessário selecionar um turno");
    }

    if (motivo === "" || motivo === null) {
        listaDeCamposInvalidos.push("É necessário selecionar um motivo");
    }

    if (listaDeCamposInvalidos.length > 0) {

        alertDeErro(listaDeCamposInvalidos);
        return 0;

    } else {

        alertDeSucesso();

        setTimeout(function () {
            document.formularioPacienteExtra.submit();
        }, 1000);

    }
}

// Abrir modal de filtro do PDF
function abrirModalPdf() {
    $('#modalPdf').modal('show');
}

// Validar período antes de gerar o PDF
// Validar período antes de gerar o PDF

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

// Limpar campos de data do filtro PDF
function limparDatasPdf() {
    document.getElementById("dataInicioPdf").value = "";
    document.getElementById("dataFimPdf").value = "";
}

