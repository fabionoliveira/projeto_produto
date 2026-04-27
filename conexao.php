<?php
// Define o endereço do servidor de banco de dados (geralmente localhost no Laragon)
$host = "localhost";
// Define o usuário padrão do MySQL
$user = "root";
// Define a senha (vazia por padrão no ambiente de desenvolvimento local)
$pass = ""; 
// Define o nome do banco de dados que criamos para este projeto
$dbname = "dataprodutos";

// Executa a função de conexão do PHP com o MySQL usando os parâmetros definidos acima
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Verifica se a conexão falhou; se sim, interrompe o script e exibe o erro exato
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>
