<?php
include_once "databaseConnection.php";
$conexao = DatabaseConnection::getInstance();
$linhas = $conexao->query("SELECT * FROM casas ");

foreach($linhas as $l){
    echo $l["bairro"];
    
    echo "<br/>";
}