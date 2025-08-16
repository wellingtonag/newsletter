<?php 
/**
 * Renderiza a página de resposta
 */
function renderResponse($message, $isSuccess = true) {
    $icon = $isSuccess ? '✓' : '✗';
    $iconColor = $isSuccess ? '#4CAF50' : '#F44336'; // Verde para sucesso, vermelho para erro
    
    echo "<!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Resultado da Inscrição</title>
<style>
    body { 
        font-family: 'Segoe UI', Roboto, Arial, sans-serif; 
        background: linear-gradient(135deg, #5f6061, #e2e8ec); 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        height: 100vh; /* ajuste para altura exata da tela */
        margin: 0; 
        overflow: hidden; /* remove qualquer scroll */
    }
    .response-container { 
        background: rgba(255,255,255,0.95); 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 6px 12px rgba(0,0,0,0.25);
        color: #333;
        text-align: center;
        max-width: 500px;
        width: 100%;
    }
    .response-icon {
                font-size: 50px;
                margin-bottom: 20px;
                color: $iconColor;
                font-weight: bold;
            }
    .response-container h2 {
        margin-top: 0;
        color: #3a3a3a;
    }
    .response-container a {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        background: #ffc340;
        color: #3a3a3a;
        padding: 12px 24px;
        border-radius: 4px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .response-container a:hover {
        background: #ffb310;
        transform: translateY(-2px);
    }
</style>

    </head>
    <body>
        <div class='response-container'>
            <div class='response-icon'>$icon</div>
            <h2>$message</h2>
            <a href='index.php'>Voltar ao site</a>
        </div>
    </body>
    </html>";
}
?>