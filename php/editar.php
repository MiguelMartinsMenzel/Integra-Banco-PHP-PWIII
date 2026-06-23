<?php

require "Usuario.class.php";

$usuario = new Usuario();
$usuario->conecta();

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $info = $usuario->localizarUsuario($id);

    if(empty($info)){
        echo "Usuário não encontrado!";
        exit();
    }

}else{
    echo "ID não informado. Impossível editar o usuário.";
    exit();
}

if(isset($_POST['id'])){

    $id    = $_POST['id'];
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $editar = $usuario->alterarUsuario($id, $nome, $email, $senha);

    if($editar){
        header("Location: tabela.php");
        exit();
    }else{
        echo "Erro ao editar usuário!";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>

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
            width: 350px;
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
            background: #22c55e;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #16a34a;
        }

        input[type="reset"] {
            background: #ef4444;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="reset"]:hover {
            background: #dc2626;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Editar Usuário</h2>

    <form action="" method="POST">

        <input type="hidden" name="id" value="<?php echo $info['id']; ?>">

        <input type="text" name="nome" value="<?php echo $info['nome']; ?>">
        <input type="text" name="email" value="<?php echo $info['email']; ?>">
        <input type="password" name="senha" value="<?php echo $info['senha']; ?>">

        <input type="submit" name="btn" value="Salvar">

        <input type="reset" value="Limpar">

    </form>
</div>

</body>
</html>