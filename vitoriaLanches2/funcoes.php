<?php
session_start();
include("conexao.php");

// Função para cadastrar cliente
function cadastrarCliente($nome, $telefone, $endereco) {
    global $conn;
    $sql = "INSERT INTO tb_cliente (tb_cliente_nome, tb_cliente_tel, tb_cliente_endereco)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $telefone, $endereco);
    return $stmt->execute();
}

// Função para cadastrar usuário
function cadastrarUsuario($nome, $senha, $tipo = 'cliente') {
    global $conn;
    $sql = "INSERT INTO usuario (usuario_nome, usuario_senha, usuario_tipo)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $senha, $tipo);
    return $stmt->execute();
}

// Função para login
function loginUsuario($nome, $senha) {
    global $conn;
    $sql = "SELECT * FROM usuario WHERE usuario_nome = ? AND usuario_senha = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nome, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['usuario'] = $user; // guarda o usuário logado
        return true;
    } else {
        return false;
    }
}

// Função para verificar se está logado
function estaLogado() {
    return isset($_SESSION['usuario']);
}

// Função para redirecionar se não estiver logado
function bloquearSeNaoLogado() {
    if (!estaLogado()) {
        header("Location: login.php");
        exit;
    }
}

// Buscar produtos
function listarProdutos() {
    global $conn;
 
    $sql = "SELECT * FROM tb_produto";
    $resultado = $conn->query($sql);
 
    $produtos = [];
    while ($row = $resultado->fetch_assoc()) {
        $produtos[] = $row;
    }
    return $produtos;
}
 
// Função para o adm adicionar produto (exemplo simples)
function adicionarP($nome, $tipo, $desc, $preco) {
    global $conn;
    $sql = "INSERT INTO tb_produto (produto_nome, produto_tipo, produto_desc, produto_preco)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssd", $nome, $tipo, $desc, $preco);
    return $stmt->execute();
}
?>
