<?php

class ExploreController extends Controller{


    public function index()
    {
        $dados = array();

    
        $this->carregarViews('explore', $dados);
    }
    


}