<?php
    // Cabeçalho informando que é JSON 
    header('Content-Type: application/json');
    $response = array(); // Inicializa o array de resposta

    // Testa se foi chamado pelo método POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST' )
    {

        require_once('Config.php'); 
        
        $api_token = $_POST['api_token'] ?? ''; // Usa o operador '??' para evitar Warning
        

        if ($api_token === $Token ) // Use '===' para comparação estrita e segura
        {
            // Inclui a conexão ao banco (assumindo que $conn é a conexão mysqli)
            require_once('dbConnect.php');
     
            $idPlanta = $_POST['id'] ?? null; // Usa idPlanta para ser mais claro
            
 
            $query = 'SELECT 
                        p.id_planta, 
                        p.nome_popular,
                        e.tipo_especie AS especie_tipo,
                        l.nome_local AS local_nome,
                        p.qtd_rega 
                    FROM Plantas p
                    INNER JOIN Especies e ON p.id_especie = e.id_especie
                    INNER JOIN Locais l ON p.id_local = l.id_local
                    WHERE p.id_planta = ?'; // <--- Placeholder seguro
            
            // Preparar a consulta ao banco
            $stmt = mysqli_prepare($conn, $query);
            
            if ($idPlanta === null) {
                $response['erro'] = "ID da Planta não fornecido.";
            } else {
                // Liga a variável $idPlanta ao placeholder (?) como um inteiro ('i')
                mysqli_stmt_bind_param($stmt, "i", $idPlanta);
                
                // Executa e armazena a query na memória
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);
                
                // Associa os campos da query a variáveis no php
                // As variáveis de retorno refletem as colunas selecionadas acima (p.id_planta, etc.)
                mysqli_stmt_bind_result($stmt, $id, $nome, $especie_tipo, $local_nome, $qtd_rega);
                
                // Carrega os dados em um array
                if (mysqli_stmt_num_rows($stmt) > 0 )
                {
                    while (mysqli_stmt_fetch($stmt))
                    {
                        // Para consulta de item único, geralmente se retorna um objeto,
                        // mas se mantiver a estrutura de array, adicione o resultado.
                        // Aqui, usei $response['data'] para manter o array principal limpo.
                        $response['data'][] = array( 
                            "id" => $id,
                            "nome" => $nome,
                            "especie_tipo" => $especie_tipo,
                            "local_nome" => $local_nome,
                            "qtd_rega" => $qtd_rega
                        );
                    }
                }
                else
                {
                    $response['warning'] = "Registro não encontrado.";
                }
                
                mysqli_stmt_close($stmt);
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

    // Enviar o array com os dados para a tela em formato json
    echo json_encode($response);
?>