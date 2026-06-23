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
    <title>Alteração de Registro</title>
</head>
<body>

    <h2>Cadastro de Usuários</h2>

    <form action="" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?php echo $info['id']; ?>"
        >

        <input
            type="text"
            name="nome"
            value="<?php echo $info['nome']; ?>"
        >

        <input
            type="text"
            name="email"
            value="<?php echo $info['email']; ?>"
        >

        <input
            type="text"
            name="senha"
            value="<?php echo $info['senha']; ?>"
        >

        <input
            type="submit"
            name="btn"
            value="Salvar"
        >
        
        <input
            type="reset"
            value="Limpar"
        >

    </form>

</body>
</html>