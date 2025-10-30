<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuariosEdit extends Component
{

    public $usuarioId;
    public $nome;
    public $email;
    public $password;

    public function mount($id)
    {
        $usuario = Usuario::find($id);
        if($usuario == null) {
            session()->flash('error', 'ID de Usuario nao encontrado');
        } else {
            $this->usuarioId = $usuario->id;
            $this->nome = $usuario->nome;
            $this->email = $usuario->email;
            $this->password = $usuario->password;
        }
    }

    public function update(){
        // $this->validate();

        $usuario = Usuario::find($this->usuarioId);
        $usuario->update([
            'nome' => $this->nome,
            'email' => $this->email,
            'senha' => $this->password
        ]);

        $usuario->save();
        
        session()->flash('message', 'Usuario atualizado com sucesso');
        // return redirect()->route('')
    }

    public function render()
    {
        return view('livewire.usuarios.usuarios-edit');
    }
}
