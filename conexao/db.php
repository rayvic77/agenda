<?php

$host = 'localhost';
$user = 'root'; 
$password = ''; 
$database = 'agenda';


$conexao = mysqli_connect($host, $user, $password, $database);

mysqli_set_charset($conexao, 'utf8mb4');

if (mysqli_connect_errno()) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}


?>
  