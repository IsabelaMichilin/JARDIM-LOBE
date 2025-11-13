<?php
    header('Content-Type: application/json');
    $response = array();

    if ($_SERVER['REQUEST_METHOD'] == 'POST' )
    {
        // 1. Incluir config (define $Token) e conectar ao DB
        require_once('config.php');
        require_once('dbConnect.php'); // Assumindo que $conn é a conexão mysqli

        // 2. Autenticação usando a variável $Token do config.php
        $api_token = $_POST['api_token'] ?? '';
        
        if ($api_token === $Token) 
        {
            $id = $_POST['id'] ?? null;
            
            if (!$id) {
                $response['erro'] = "ID da planta não fornecido.";
            } else {
                
                // 3. Segurança: Prepared Statement (id_planta é a PK na tabela Plantas)
                $stmt = $conn->prepare("DELETE FROM Plantas WHERE id_planta = ?"); 
                
                // Liga a variável $id ao placeholder (?) como um inteiro ('i')
                $stmt->bind_param("i", $id);
                
                // Executa o comando
                $result = $stmt->execute();
                
                if ($result)
                {
                    // Verifica quantas linhas foram afetadas
                    if ($stmt->affected_rows > 0)
                        $response['apagado'] = true; // Registro deletado com sucesso
                    else
                        $response['apagado'] = false; // Não apagou (ID não encontrado ou erro silencioso)
                }
                else 
                {
                    // Erro na execução
                    $response['erro'] = "Erro na execução do delete: " . $stmt->error;
                }
                
                $stmt->close();
            }
        }
        else
        {
            $response['auth_token'] = false;
            $response['erro'] = "Token de API inválido.";
        }
    }
    else
    {
        $response['erro'] = "Método de requisição inválido. Use POST.";
    }

    // Enviar a resposta final em JSON
    echo json_encode($response);
?>