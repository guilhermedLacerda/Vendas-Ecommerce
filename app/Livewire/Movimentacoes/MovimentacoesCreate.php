<?php

namespace App\Livewire\Movimentacoes;

use App\Models\Movimentacao;
use App\Models\Produto;
use Livewire\Component;

class MovimentacoesCreate extends Component
{

    public $produto;
    public $tipo;
    public $quantidade;
    public $data_movimentacao;

     public function store(){

        if ($this->produto == null){
            session()->flash('error', 'nao foi possivel achar o produto');
        }

        Movimentacao::create([
            'produto_id' => $this->produto,
            'tipo' => $this->tipo,
            'quantidade' => $this->quantidade,
            'data_movimentacao' => $this->data_movimentacao = now()
        ]);

        $produto = Produto::find($this->produto);

        if($this->tipo == 'entrada'){
            $produto->quantidade = $produto->quantidade + $this->quantidade;
        }

        if($this->tipo == 'saida'){
            $produto->quantidade = $produto->quantidade - $this->quantidade;
        }

        $produto->save();

        session()->flash('message', 'Movimentação cadastrada com sucesso');
        $this->reset('tipo', 'quantidade', 'data_movimentacao', 'produto');
    }



    public function render()
    {
        $produtos = Produto::all();
        return view('livewire.movimentacoes.movimentacoes-create', compact('produtos'));
    }
}
