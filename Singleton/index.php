<?php
include_once "databaseConnection.php";
// Obtém a instância da classe DatabaseConnection
$db = DatabaseConnection::getInstance();
// Conecta-se ao banco de dados
$db->connect();
// Executa uma consulta SQL
$result = $db->query("SELECT * FROM proprietarios");
// Exibe os resultados na tela
foreach ($result as $row) {
    echo $row["proprietario"] . "\n";
}
$db1 = DatabaseConnection::getInstance();
$db2 = DatabaseConnection::getInstance();
$db3 = DatabaseConnection::getInstance();