<?php

class DashController extends Controller{


    public function index()
    {
        $dados = array();

    
        $this->carregarViews('admin/dash', $dados);
    }
    


}