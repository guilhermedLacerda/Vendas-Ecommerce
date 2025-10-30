<?php

namespace App\Livewire\Movimentacoes;

use App\Models\Movimentacao;
use Livewire\Component;

class MovimentacoesDelete extends Component
{

    public $movimentacaoId;
    public $nome;

    public function mount($id){
        $movimentacao = Movimentacao::find($id);
        if($movimentacao == null) {
            session()->flash('error', 'Usuario nao encontrado');
        } else {
            $movimentacao = Movimentacao::find($id);
            $this->movimentacaoId = $movimentacao->id;
            $this->nome = $movimentacao->nome;
        }
    }

    public function delete(){
        $movimentacao = Movimentacao::find($this->produtoId);
        $movimentacao->delete();

        session()->flash('message', 'Movimentação excluida com sucesso');
        // return redirect()->route('movimentacao.index');
    }


    public function render()
    {
        return view('livewire.movimentacoes.movimentacoes-delete');
    }
}
