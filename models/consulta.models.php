<?php
require_once "conexao.php";

class ModeloConsulta {


    /* ============================
       Buscar próximo paciente (ordem de prioridade)
    ============================ */
    public static function mdlProximaConsulta() {
        $conn = Conexao::conectar();

        $sql = "
            SELECT cr.id_triagem, cr.classificacao_risco, cr.data, t.id_paciente
            FROM classificacao_risco cr
            INNER JOIN triagem t ON cr.id_triagem = t.id_triagem
            WHERE cr.status = 'aguardando'
            ORDER BY 
              CASE 
                WHEN cr.classificacao_risco = 'vermelho' THEN 1
                WHEN cr.classificacao_risco = 'laranja' THEN 2
                WHEN cr.classificacao_risco = 'amarelo' THEN 3
                WHEN cr.classificacao_risco = 'verde' THEN 4
                WHEN cr.classificacao_risco = 'azul' THEN 5
                ELSE 6
              END,
              cr.data ASC
            LIMIT 1
        ";

        $res = mysqli_query($conn, $sql);
        $paciente = null;

        if ($res && mysqli_num_rows($res) > 0) {
            $paciente = mysqli_fetch_assoc($res);
        }

        mysqli_close($conn);
        return $paciente;
    }

    /* ============================
       Criar consulta automática
    ============================ */
    public static function mdlCriarConsultaAutomatica($id_medico, $id_triagem) {
        $conn = Conexao::conectar();

        $sql = "INSERT INTO consulta (diagnostico, receita, data_hora, id_triagem, id_medico, status)
                VALUES ('', '', NOW(), '$id_triagem', '$id_medico', 'em_andamento')";
        $res = mysqli_query($conn, $sql);

        if ($res) {
            $sql2 = "UPDATE classificacao_risco SET status = 'em_atendimento' WHERE id_triagem = '$id_triagem'";
            mysqli_query($conn, $sql2);
        }

        mysqli_close($conn);
        return $res;
    }

    /* ============================
       Verificar se médico está livre
    ============================ */
    public static function mdlMedicoLivre($id_medico) {
        $conn = Conexao::conectar();
        $sql = "SELECT * FROM consulta WHERE id_medico = '$id_medico' AND status = 'em_andamento'";
        $res = mysqli_query($conn, $sql);
        $ocupado = mysqli_num_rows($res) > 0;
        mysqli_close($conn);
        return !$ocupado; // retorna true se estiver livre
    }
}


