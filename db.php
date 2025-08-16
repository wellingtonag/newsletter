<?php
// Arquivo de conexão com o banco de dados
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'newsletter';

$conn = new mysqli($host, $user, $pass, $dbname);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
