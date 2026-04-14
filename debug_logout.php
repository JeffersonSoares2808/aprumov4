<?php
// Script de debug para testar o logout
session_start();

// Incluir os arquivos necessários
require_once __DIR__ . '/app/Core/Session.php';
require_once __DIR__ . '/app/Services/AuthService.php';

echo "<h2>Debug do Logout</h2>";

// Verificar se há sessão ativa
echo "<h3>Status Atual da Sessão:</h3>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

// Testar o método AuthService::logout()
echo "<h3>Testando AuthService::logout():</h3>";
try {
    echo "Chamando AuthService::logout()...<br>";
    \App\Services\AuthService::logout();
    echo "Logout executado com sucesso!<br>";
} catch (Exception $e) {
    echo "ERRO no logout: " . $e->getMessage() . "<br>";
}

// Verificar status após logout
echo "<h3>Status da Sessão Após Logout:</h3>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

// Testar redirecionamento
echo "<h3>Testando Redirecionamento:</h3>";
echo "<a href='/login'>Clique aqui para ir para o login</a>";
?>
