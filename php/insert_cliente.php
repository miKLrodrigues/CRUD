<?php

include 'conexao.php';

//receber dados do formulario

$nm_emprego = $_POST['nm_emprego'];
$nr_contato = $_POST['nr_contato'];
$nm_contato = $_POST['nm_contato'];

$insert = "INSERT INTO tb_cliente values(NULL, '$nome', '$email', '$usuario', '$senha')";

$query = $conexao->query($insert);

if ($query == true) {
    echo "<script alert ('usuario cadastrado com sucesso!'); history.back() </script";
}

?>