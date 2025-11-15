<?php
// Carrega o autoloader do Composer
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. SIMULAÇÃO DE DADOS DO FORMULÁRIO (Substitua por $_POST)
// Em um ambiente real, você faria a validação e captura dos dados aqui:
// $nome = $_POST['nome'];
// $mensagem = $_POST['mensagem'];
$nome = 'Usuário de Teste';
$email_remetente_formulario = 'teste@exemplo.com'; // E-mail que o usuário preencheu no formulário
$mensagem = 'Esta é uma mensagem de teste enviada do formulário do meu site no InfinityFree.';

// 2. CONFIGURAÇÕES ESSENCIAIS DO GMAIL
$host_smtp = 'smtp.gmail.com';
$porta_tls = 587;
$username_gmail = 'seuemail@gmail.com';             // <-- **SEU E-MAIL DO GMAIL**
$senha_app_gmail = 'sua-senha-de-app';                // <-- **SUA SENHA DE APP DO GOOGLE**
$email_destino = 'seuemail@gmail.com';              // <-- **SEU E-MAIL DE DESTINO (O SEU PRÓPRIO)**

// 3. INICIALIZAÇÃO DO PHPMailer
$mail = new PHPMailer(true);

try {
    // Configurações do Servidor SMTP
    $mail->isSMTP();
    $mail->Host       = $host_smtp;
    $mail->SMTPAuth   = true;
    $mail->Username   = $username_gmail;
    $mail->Password   = $senha_app_gmail;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $porta_tls;

    // Configurações de E-mail
    // O remetente "From" deve ser o seu e-mail do Gmail, para evitar problemas de autenticação
    $mail->setFrom($username_gmail, 'Notificação do Site');

    // O "Reply-To" é importante para que, ao responder, você responda ao usuário do formulário
    $mail->addReplyTo($email_remetente_formulario, $nome);

    // Destinatário (Você)
    $mail->addAddress($email_destino, 'Meu E-mail');

    // Conteúdo da Mensagem
    $mail->isHTML(true);
    $mail->Subject = 'NOVA MENSAGEM DO FORMULÁRIO: ' . $nome;

    $corpo_html = "
        <h1>Detalhes da Mensagem</h1>
        <hr>
        <p><strong>Nome:</strong> {$nome}</p>
        <p><strong>E-mail de Contato:</strong> {$email_remetente_formulario}</p>
        <p><strong>Mensagem:</strong></p>
        <p>{$mensagem}</p>
    ";

    $mail->Body    = $corpo_html;
    $mail->AltBody = "Nome: {$nome}\nE-mail de Contato: {$email_remetente_formulario}\nMensagem: {$mensagem}";

    $mail->send();
    echo '✅ Mensagem enviada para o seu e-mail com sucesso!';

} catch (Exception $e) {
    echo "❌ A mensagem não pôde ser enviada. Por favor, verifique as configurações. Erro do Mailer: {$mail->ErrorInfo}";
}

?>