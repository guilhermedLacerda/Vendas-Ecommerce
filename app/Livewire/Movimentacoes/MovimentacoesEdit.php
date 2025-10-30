<?php

namespace App\Livewire\Movimentacoes;

use Livewire\Component;

class MovimentacoesEdit extends Component
{

    public $produto;
    public $tipo;
    public $quantidade;
    public $data_movimentacao;

    

    public function render()
    {
        return view('livewire.movimentacoes.movimentacoes-edit');
    }
}
