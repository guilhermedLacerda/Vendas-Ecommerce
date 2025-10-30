<?php

use App\Livewire\Movimentacoes\MovimentacoesCreate;
use App\Livewire\Produtos\ProdutosCreate;
use App\Livewire\Produtos\ProdutosDelete;
use App\Livewire\Produtos\ProdutosEdit;
use App\Livewire\Produtos\ProdutosIndex;
use App\Livewire\Usuarios\UsuariosCreate;
use App\Livewire\Usuarios\UsuariosDelete;
use App\Livewire\Usuarios\UsuariosEdit;
use Illuminate\Support\Facades\Route;

Route::get('usuario/create', UsuariosCreate::class)->name('usuario.create');
Route::get('usuario/{id}/edit', UsuariosEdit::class)->name('usuario.edit');
Route::get('usuario/{id}/delete', UsuariosDelete::class)->name('usuario.delete');

Route::get('produto/create', ProdutosCreate::class)->name('produto.create');
Route::get('produto/{id}/edit', ProdutosEdit::class)->name('produto.edit');
Route::get('produto/{id}/delete', ProdutosDelete::class)->name('produto.delete');
Route::get('produto/index', ProdutosIndex::class)->name('produto.index');

Route::get('movimentacao/create', MovimentacoesCreate::class)->name('movimentacao.create');