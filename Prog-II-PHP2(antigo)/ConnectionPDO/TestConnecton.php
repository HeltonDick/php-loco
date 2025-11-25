<?php
require_once "Database.php";

try {
    $conn = Database::getConnection();
    echo "Conectado com sucesso!";
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}
