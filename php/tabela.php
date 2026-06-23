<?php

require "Usuario.class.php";

$usuario = new Usuario();

$conn = $usuario->conecta();

if(!$conn){
    echo "Erro ao conectar ao banco!";
    exit();
}

$usuarios = $usuario->listarUsuarios();

$table = '
<table class="table table-striped table-hover">
<thead>
<tr>
    <th>Selecionar Usuário</th>
    <th>Codigo</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Ações</th>
</tr>
</thead>
<tbody>
';

foreach($usuarios as $item){
    

    $id = $item['id'];
    $nome = $item['nome'];
    $email = $item['email'];

    $table .= '
    <tr>
        <td>
            <input type="checkbox">
        </td>

        <td>'.$id.'</td>
        <td>'.$nome.'</td>
        <td>'.$email.'</td>

        <td class="text-nowrap">

            <a href="editar.php?id='.$id.'" class="btn btn-primary btn-sm">
                Editar
            </a>

            <a href="deletar.php?id='.$id.'" class="btn btn-danger btn-sm">
                Excluir
            </a>

        </td>
    </tr>
    ';
}

$table .= '
</tbody>
</table>
';



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Tabela de Usuários</title>

    <style>

        body{
            background: #121212;
        }

        .card-tabela{
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,.4);
        }

    </style>

</head>
<body class="container">

    <a href="cadastrar.php" class="btn btn-success mt-3">
        Novo Usuário
    </a>

    <h2 class="mt-3 text-white">
        LISTA DE USUARIOS
    </h2>

    <div class="card-tabela mt-4">

        <?php echo $table; ?>

    </div>

</body>
</html>