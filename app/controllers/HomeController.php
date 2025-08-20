<?php

class HomeController extends Controller{

    private $modelUC;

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
    


}