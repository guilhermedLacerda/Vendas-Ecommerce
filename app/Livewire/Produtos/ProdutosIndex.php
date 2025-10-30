<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;
use Livewire\WithPagination;

class ProdutosIndex extends Component
{

     use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 15]
    ];


    public function render()
    {
        $produtos = Produto::where('nome', 'like', "{$this->search}%")
        ->orWhere('descricao', 'like', "{$this->search}%")
        ->orWhere('preco', 'like', "{$this->search}%")
        ->orWhere('quantidade', 'like', "{$this->search}%")
        ->orWhere('quantidade_minima', 'like', "{$this->search}%")
        ->paginate($this->perPage);

        return view('livewire.produtos.produtos-index', compact('produtos'));
    }
}