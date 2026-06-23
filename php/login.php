<?php
session_start();

require "Usuario.class.php";

$msg = "";

if (isset($_POST['nome'], $_POST['email'], $_POST['senha'])) {

    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = new Usuario();
    $usuario->conecta();

    if ($usuario->checkUser($email)) {

        if ($usuario->checkPass($email, $senha)) {

            $_SESSION['nome'] = $nome;
            header("Location: home.php");
            exit;

        } else {
            $msg = "Senha incorreta!";
        }

    } else {

        $usuario->inserirUsuario($nome, $email, $senha);
        $_SESSION['nome'] = $nome;
        header("Location: home.php");
        exit;
    }

} else {
    $msg = "Preencha todos os campos!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Cadastro</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f0f10;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .card {
            background: #1a1a1d;
            padding: 30px;
            border-radius: 12px;
            width: 340px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        input[type="text"],
        input[type="password"] {
            background: #2a2a2e;
            color: #fff;
        }

        input[type="submit"] {
            background: #ff6600ff;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #ff6600ff;
        }

        .msg {
            margin-top: 10px;
            text-align: center;
            font-size: 13px;
            color: #f87171;
        }

        .hint {
            text-align: center;
            font-size: 12px;
            color: #aaa;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="card">

    <h2>Entrar / Criar Conta</h2>

    <form method="POST">

        <input type="text" name="nome" placeholder="Seu nome">
        <input type="text" name="email" placeholder="Seu e-mail">
        <input type="password" name="senha" placeholder="Sua senha">

        <input type="submit" value="Acessar">

    </form>

    <?php if (!empty($msg)) { ?>
        <div class="msg">
            <?php echo $msg; ?>
        </div>
    <?php } ?>

    <div class="hint">
        Se não existir conta, ela será criada automaticamente
    </div>

</div>

</body>
</html>