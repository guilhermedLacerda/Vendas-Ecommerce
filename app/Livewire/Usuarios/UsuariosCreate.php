<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuariosCreate extends Component
{

    public $nome;
    public $email;
    public $password;

    public function store(){
        Usuario::create([
            'nome' => $this->nome,
            'email' => $this->email,
            'password' => $this->password
        ]);

        session()->flash('message', 'Usuario cadastrado com sucesso');
        $this->reset('nome', 'email', 'password');
    }


    public function render()
    {
        return view('livewire.usuarios.usuarios-create');
    }
}
