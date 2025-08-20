<?php

class UC extends Model
{

    // Um método para listar todas as empresas
    public function getTodasUC()
    {
        $sql = "SELECT * FROM tbl_labirinto";

        $stmt = $this->db->query($sql);
    
        return $stmt->fetchALL(PDO::FETCH_ASSOC);

    }

}


// OBS - Query = Executa direto a função, Prepare = prepara toda a estrutura antes de executar
// Foreach = Laço de repetição (Loop)
// BindValue = É usado quando tem um array com diversos parametros 
// BindParam = É usado para somente um parametro 
