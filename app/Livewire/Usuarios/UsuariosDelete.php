<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuariosDelete extends Component
{
    public $usuarioId;
    public $nome;

    public function mount($id){
        $usuario = Usuario::find($id);
        if($usuario == null) {
            session()->flash('error', 'Usuario nao encontrado');
        } else {
            $usuario = Usuario::find($id);
            $this->usuarioId = $usuario->id;
            $this->nome = $usuario->nome;
        }
    }

    public function delete(){
        $usuario = Usuario::find($this->usuarioId);
        $usuario->delete();

        session()->flash('message', 'Usuario excluido com sucesso');
        // return redirect()->route()
    }

    public function render()
    {
        return view('livewire.usuarios.usuarios-delete');
    }
}
