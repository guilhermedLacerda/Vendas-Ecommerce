<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutosEdit extends Component
{

    public $produtoId;
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade;
    public $quantidade_minima;

    public function mount($id)
    {
        $produto = Produto::find($id);
        if($produto == null) {
            session()->flash('error', 'ID de Produto nao encontrado');
        } else {
            $this->produtoId = $produto->id;
            $this->nome = $produto->nome;
            $this->descricao = $produto->descricao;
            $this->preco = $produto->preco;
            $this->quantidade = $produto->quantidade;
            $this->quantidade_minima = $produto->quantidade_minima;
        }
    }

    public function update(){
        // $this->validate();

        $produto = Produto::find($this->produtoId);
        $produto->update([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade' => $this->quantidade,
            'quantidade_minima' => $this->quantidade_minima
        ]);

        $produto->save();
        
        session()->flash('message', 'Produto atualizado com sucesso');
        return redirect()->route('produto.index');
    }

    public function render()
    {
        return view('livewire.produtos.produtos-edit');
    }
}
