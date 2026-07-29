<?php

$conn = new mysqli(
    "mysql",
    "usuario",
    "senha",
    "sistema"
);

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

echo "<h1>Conexão com MySQL realizada com sucesso!</h1>";

?>