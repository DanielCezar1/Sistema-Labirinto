<?php

class UcController extends Controller
{

    private $modelUC;

    //Construir algo automaticamente - executa todos os dados | Instanciou uma classe e será executado 
    public function __construct()
    {

        $this->modelUC = new UC();
    }

    public function index()
    {
        $dados = array();

        $todasUcs = $this->modelUC->getTodasUC();
        $dados['uc'] = $todasUcs;

        $this->carregarViews('home', $dados);
    }

    public function detalhe($link)
    {
        $dados = array();

        $uc = $this->modelUC->getTodasUC();

        foreach ($uc as $linha) {
            if ($this->gerarUC($linha['nome_uc']) == $link) {
                $dados['detalhe'] = $linha;
                $dados['titulo'] = $linha['nome_uc'];
                $this->carregarViews('detalhe-uc', $dados);
                return;
            }
        }

        echo "UC não encontrada!";
    }


    function gerarUC($link)
    {

        $link = mb_strtolower($link, 'UTF-8');
        $caracter = [


            'á' => 'a',
            'à' => 'a',
            'ã' => 'a',
            'â' => 'a',
            'ä' => 'a',
            'é' => 'e',
            'è' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'í' => 'i',
            'ì' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ó' => 'o',
            'ò' => 'o',
            'õ' => 'o',
            'ô' => 'o',
            'ö' => 'o',
            'ú' => 'u',
            'ù' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ç' => 'c',
            ' ' => '-',
            '!' => '',
            '"' => '',
            '#' => '',
            '$' => '',
            '%' => '',
            '&' => '',
            "'" => '',
            '(' => '',
            ')' => '',
            '*' => '',
            '+' => '',
            ',' => '',
            '.' => '',
            '/' => '',
            ':' => '',
            ';' => '',
            '<' => '',
            '=' => '',
            '>' => '',
            '?' => '',
            '@' => '',
            '[' => '',
            ']' => '',
            '^' => '',
            '`' => '',
            '{' => '',
            '|' => '',
            '}' => '',
            '~' => '',
            '\\' => '',
            '–' => '-',
            '—' => '-',
            '“' => '',
            '”' => '',
            '´' => '',
        ];

        $link = strtr($link, $caracter);

        return $link;
    }
}
