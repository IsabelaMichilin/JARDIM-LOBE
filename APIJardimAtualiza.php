<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' )
{
    try {
        require_once('Config.php'); 
        
        $api_token = $_POST['api_token'] ?? '';
        
        if ($api_token !== $Token)
        {
            $response['status'] = 'erro';
            $response['mensagem'] = "Token de autenticação inválido.";
            echo json_encode($response);
            exit;
        }

        $id_planta = $_POST['id'] ?? null;
        $nome_popular = $_POST['nome_popular'] ?? null;
        $tipo_especie = $_POST['tipo_especie'] ?? null;
        $qtd_rega = $_POST['qtd_rega'] ?? null;
        $nome_local = $_POST['nome_local'] ?? null;
        $foto_url = $_POST['foto_url'] ?? null;
        
        if (!$id_planta || !$nome_popular || !$tipo_especie || !$qtd_rega || !$nome_local) {
            throw new Exception("Dados incompletos ou ID da planta faltando.");
        }


        require_once('dbConnect.php'); 
        mysqli_set_charset($conn, $charset);
        
        $query = 'UPDATE plantas SET 
                    nome_popular = ?, 
                    tipo_especie = ?, 
                    qtd_rega = ?, 
                    nome_local = ?, 
                    foto_url = ?
                  WHERE id = ?';
        
        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, 'sssssi', $nome_popular, $tipo_especie, $qtd_rega, $nome_local, $foto_url, $id_planta);

        $result = mysqli_stmt_execute($stmt);
        

        $response = array();
        
        if ($result)
        {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $response['status'] = 'sucesso';
                $response['mensagem'] = "Planta '$nome_popular' (ID: $id_planta) alterada com sucesso!";
            } else {
                $response['status'] = 'aviso';
                $response['mensagem'] = "Planta não alterada. Nenhum registro afetado (talvez o ID não exista ou não houve mudança de dados).";
            }
        }
        else 
        {
            $response['status'] = 'erro';
            $response['mensagem'] = "Erro na execução do UPDATE: " . mysqli_error($conn);
        }
        
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

    } catch (Exception $e) {

        $response['status'] = 'erro';
        $response['mensagem'] = "Falha na API: " . $e->getMessage();
    }
    
    echo json_encode($response);
}
?>