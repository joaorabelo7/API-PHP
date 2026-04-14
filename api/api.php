<?php

    header("Content-Type:application/json");

    $metodo = $_SERVER['REQUEST_METHOD'];
    
    $arquivo = 'usuarios.json';

    if(!file_exists($arquivo)){
        file_put_contents($arquivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    $usuarios = [
        ["id"=> 1, "nome" => "Maria Souza", "email" => "maria@email.com"],
        ["id"=> 2, "nome" => "João Souza", "email" => "Joao@email.com"]
    ];
    $usuarios = json_decode(file_get_contents($arquivo), true);
    

    switch ($metodo) {
        case "GET":
            // echo"Aqui ações do método GET";
            echo json_encode($usuarios);
            break;
        case "POST":
            // echo"Aqui ações do método POST";
            $dados = json_decode(file_get_contents('php://input'), true);
            $novoUsuario = [
                "id" => $dados['id'],
                "nome" => $dados['nome'],
                "email" => $dados['email']
            ];

            array_push($usuarios, $novoUsuario);
            echo json_encode('Usuário inserido com sucesso');

            break;
        default:
            echo"Método não encontrado";
            break;
    }

    // echo "Método da requisição: ". $metodo;







?>