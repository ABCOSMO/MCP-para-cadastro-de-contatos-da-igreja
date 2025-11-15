export async function enviarForm() {
    const form = document.querySelector('form');
    const otherFormData = new FormData(form);

    const nome = otherFormData.get('nome');
    const telefone = otherFormData.get('telefone');
    const endereco = otherFormData.get('endereco');
    const atendeCulto = otherFormData.get('pastor');

    const mensagemWhatsApp = encodeURIComponent(
        `Olá! Acabei de preencher o formulário. Nome: ${nome}, Telefone: ${telefone}, Endereço: ${endereco}, Atende Culto: ${atendeCulto}`
    );

    const whatsappURL = `https://api.whatsapp.com/send?phone=5561995520665&text=${mensagemWhatsApp}`;

    try {
        const response = await fetch('disparar-mensagem.php', {
            method: 'POST',
            body: otherFormData
        });

        if (!response.ok) {
            throw new Error('Erro na requisição: ' + response.status);
        }

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            window.location.href = whatsappURL;
        } else {
            alert('Erro ao cadastrar o usuário: ' + data.message);
        }
    } catch (error) {
        console.error('Erro ao enviar os dados:', error);
        alert('Ocorreu um erro ao enviar os dados. Por favor, tente novamente.');
    }
}

