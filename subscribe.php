<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
require 'db.php'; 
require 'response.php';
require 'newsletter.php';

// Configurações constantes
define('COMPANY_NAME', 'Dev da Vez');
define('COMPANY_EMAIL', 'teste.devdavez@gmail.com');
define('COMPANY_WEBSITE', 'https://www.devdavez.com.br');
define('LOGO_URL', 'https://devdavez.com.br/img/logo-dark.png');
define('UNSUBSCRIBE_URL', 'https://www.devdavez.com.br/unsubscribe');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação básica do email
    
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        renderResponse("Por favor, insira um endereço de email válido.", false);
        exit;
    }

    $email = trim($_POST['email']);

    try {
        // Verifica se o e-mail já está cadastrado
        $check_sql = "SELECT id FROM subscribers WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            renderResponse("Este email já está inscrito em nossa newsletter!", false);
        } else {
            // Insere o email no banco de dados
            $insert_sql = "INSERT INTO subscribers (email, subscribed_at, ip_address) VALUES (?, NOW(), ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $insert_stmt->bind_param("ss", $email, $ip_address);

            if ($insert_stmt->execute()) {
                // Configura e envia o email
                $mail = new PHPMailer(true);
                
                // Configurações do servidor SMTP
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = $_ENV['GMAIL_USER'];
                $mail->Password   = $_ENV['GMAIL_PASS']; // Senha de app do Gmail
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ];

                // Remetente e destinatário
                $mail->setFrom(COMPANY_EMAIL, COMPANY_NAME);
                $mail->addAddress($email);
                $mail->addReplyTo(COMPANY_EMAIL, COMPANY_NAME);

                // Conteúdo
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Subject = 'Bem-vindo à Newsletter da '.COMPANY_NAME.'!';
                $mail->Body = generateNewsletterHTML();
                
                // Envia o email
                $mail->send();
                
                // Log de sucesso (opcional)
                error_log("Novo inscrito: $email");
                
                renderResponse("Inscrição realizada com sucesso! Verifique seu email para confirmar.", true);
            } else {
                throw new Exception("Erro ao cadastrar: " . $conn->error);
            }
        }
    } catch (Exception $e) {
        error_log("Erro no cadastro: " . $e->getMessage());
        renderResponse("Ocorreu um erro ao processar sua inscrição. Por favor, tente novamente mais tarde.", false);
    } finally {
        // Fecha as conexões
        if (isset($check_stmt)) $check_stmt->close();
        if (isset($insert_stmt)) $insert_stmt->close();
        if (isset($conn)) $conn->close();
    }
}
?>