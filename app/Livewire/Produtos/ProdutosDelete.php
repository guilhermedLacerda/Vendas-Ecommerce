<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutosDelete extends Component
{

    public $produtoId;
    public $nome;

    public function mount($id){
        $produto = Produto::find($id);
        if($produto == null) {
            session()->flash('error', 'Usuario nao encontrado');
        } else {
            $produto = Produto::find($id);
            $this->produtoId = $produto->id;
            $this->nome = $produto->nome;
        }
    }

    public function delete(){
        $produto = Produto::find($this->produtoId);
        $produto->delete();

        session()->flash('message', 'Produto excluido com sucesso');
        return redirect()->route('produto.index');
    }


    public function render()
    {
        return view('livewire.produtos.produtos-delete');
    }
}
