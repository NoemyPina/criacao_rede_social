<?php

// 1. Traz a conexão pronta do arquivo conexao.php
require "conexao.php";

// 2. Pega os valores enviados pelo formulário
// O texto entre colchetes é o "name" do input
// no HTML
$nome  = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];
$categoria = $_POST["categoria"];
$contato = $_POST["contato"];

// 3. Salva no banco
//    Os ? são preenchidos, na ordem, pelos valores da lista
$conexao->execute_query(
    "INSERT INTO rede_social (nome, email, senha, categoria, contato) VALUES (?, ?, ?, ?, ?)",
    [$nome, $email, $senha, $categoria, $contato]
);

// 4. Se chegou até aqui, deu certo
echo "<h2>Aluno cadastrado com sucesso!</h2>";
