import { enviarForm } from "./enviarForm.js"; 

// Validação do formulário
document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Coletar dados do formulário
    const formData = {
        nome: document.getElementById('nome').value,
        telefone: document.getElementById('telefone').value,
        endereco: document.getElementById('endereco').value,
        pastor: document.querySelector('input[name="pastor"]:checked').value
    };
    
    // Aqui você pode adicionar a lógica para enviar os dados do formulário
    console.log('Dados do formulário:', formData);

    
        const btnCadastrar = await enviarForm();

        if (btnCadastrar === true) {
            alert('Formulário enviado com sucesso!');
        }
    
    // Resetar formulário
    this.reset();
});

// Máscara para telefone (opcional)
document.getElementById('telefone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    
    if (value.length <= 11) {
        value = value.replace(/(\d{2})(\d)/, '($1) $2');
        value = value.replace(/(\d{5})(\d)/, '$1-$2');
    }
    
    e.target.value = value;
});