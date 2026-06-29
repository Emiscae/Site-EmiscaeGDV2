document.getElementById('cep').addEventListener('blur', function() {
    // Pega o valor do CEP e remove traços ou espaços em branco
    let cep = this.value.replace(/\D/g, '');

    // Verifica se o CEP possui exatamente 8 números
    if (cep.length === 8) {
        
        // URL da API ViaCEP passando o CEP digitado
        const url = `https://viacep.com.br/ws/${cep}/json/`;

        // Faz a requisição para a API
        fetch(url)
            .then(response => response.json())
            .then(dados => {
                if (!dados.erro) {
                    // Preenche os campos do formulário com o retorno da API
                    document.getElementById('rua').value = dados.logradouro;
                    document.getElementById('bairro').value = dados.bairro;
                    document.getElementById('cidade').value = dados.localidade;
                    document.getElementById('uf').value = dados.uf;
                } else {
                    alert('CEP não encontrado!');
                    limparFormularioCep();
                }
            })
            .catch(erro => {
                console.error('Erro ao consultar o CEP:', erro);
                alert('Erro ao buscar o CEP. Tente novamente mais tarde.');
            });
            
    } else if (cep.length > 0) {
        alert('Formato de CEP inválido. Deve conter 8 dígitos.');
        limparFormularioCep();
    }
});

// Função auxiliar para limpar os campos caso o CEP dê erro
function limparFormularioCep() {
    document.getElementById('rua').value = '';
    document.getElementById('bairro').value = '';
    document.getElementById('cidade').value = '';
    document.getElementById('uf').value = '';
}