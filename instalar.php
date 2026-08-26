<?php

include "conexao.php";

$sql="
Create table if not exists usuarios(
    id int auto_increment primary key,
    nome varchar(100) not null,
    login varchar(150) not null unique,
    senha varchar(255) not null,
    ativo boolean not null default true
);
";
$resultado = mysqli_query($conexao, $sql);
if ($resultado = 1){
    echo "Banco instalado com sucesso";
}else{
    echo "houve algum erro na instalação";
}
?>