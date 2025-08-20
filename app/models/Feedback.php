<?php

class Feedback extends Model
{

        public function getFeedback(): array
    {

        $sql = "SELECT * FROM tbl_feedback ORDER BY id_feedback asc";

        $stmt = $this->db->query($sql);

        return $stmt->fetchALL(PDO::FETCH_ASSOC);
    }

    public function salvarEmail($nome, $idade, $turma, $clareza, $gostou, $sugestao)
    {

        $sql = "INSERT INTO tbl_feedback (
                nome_feedback, 
                idade_feedback, 
                turma_feedback, 
                clareza_conteudo_feedback, 
                gostou_mais_feedback, 
                sugestao_melhoria_feedback
            ) VALUES (
                :nome, :idade, :turma, :clareza, :gostou, :sugestao
            )";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':idade', $idade);
        $stmt->bindValue(':turma', $turma);
        $stmt->bindValue(':clareza', $clareza);
        $stmt->bindValue(':gostou', $gostou);
        $stmt->bindValue(':sugestao', $sugestao);

        return $stmt->execute();

        // toda vez que meu metodo que criar, precisar enviar informação pro 
        //banco e ela for variavel, sempre passar parâmetros, e usar o prepare para pegar parametro e variavel

    }

}