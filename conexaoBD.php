<?php

    $hostBD   = "localhost"; //Define o local do servidor do BD
    $userBD   = "root"; //Define o usuário do BD (Padrão: root)
    $senhaBD  = "root"; //Define a senha do BD (Padrão: "" para XAMPP, "root" para MAMP)
    $database = "conexaoBD"; //Define qual base será realizada a conexão

    //Função do PHP para estabelecer conexão com BD
    $conn     = mysqli_connect($hostBD, $userBD, $senhaBD, $database);

    //Verificar se houve conexão
    if(!$conn){
        echo "<p><strong>Erro de Conexão:</strong> " . mysqli_connect_error() . "</p>";
        echo "<p>Verifique se:</p>";
        echo "<ul>";
        echo "<li>O Apache e MySQL estão rodando no XAMPP</li>";
        echo "<li>O banco de dados 'inf3' foi criado</li>";
        echo "<li>As credenciais estão corretas</li>";
        echo "</ul>";
        die();
    }

?>
