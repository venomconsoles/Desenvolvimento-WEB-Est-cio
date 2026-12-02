// JavaScript basico do formulario de contato
function verificarFormulario() {
    var nome = document.getElementById("nome").value;
    var email = document.getElementById("email").value;
    var mensagem = document.getElementById("mensagem").value;

    // Verifica se algum campo esta vazio
    if (nome == "" || email == "" || mensagem == "") {
        alert("Por favor, preencha todos os campos!");
    } else {
        alert("Obrigado, " + nome + "! Seu formulario foi preenchido.");
    }

    // Nao envia dados para a internet: e apenas uma demonstracao escolar
    return false;
}
