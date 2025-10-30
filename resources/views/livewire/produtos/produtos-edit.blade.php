<div class="mt-5">

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @else
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mx-auto my-5 shadow-lg p-3 mb-5 bg-white rounded w-75">
            <h3 class="card-header d-flex justify-content-center">Editar Ambiente</h3>
            <div class="card-body">
                <form wire:submit.prevent="update">
                                   <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="nome" placeholder="Insira seu Nome " wire:model.defer="nome">
                    @error('nome') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="descricao" class="form-label">Descricao</label>
                    <input type="descricao" class="form-control" id="descricao" placeholder="Descreva o produto" wire:model.defer="descricao">
                    @error('descricao') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                  <div class="mb-3">
                    <label for="preco" class="form-label">Preco</label>
                    <input type="preco" class="form-control" id="preco" placeholder="Insira o preço do produto" wire:model.defer="preco">
                    @error('preco') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                 <div class="mb-3">
                    <label for="quantidade" class="form-label">Quantidade</label>
                    <input type="quantidade" class="form-control" id="quantidade" placeholder="Insira a quantidade de produtos" wire:model.defer="quantidade">
                    @error('quantidade') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                 <div class="mb-3">
                    <label for="quantidade_minima" class="form-label">Quantidade minima</label>
                    <input type="quantidade_minima" class="form-control" id="quantidade_minima" placeholder="Insira a quantidade minima de produtos" wire:model.defer="quantidade_minima">
                    @error('quantidade_minima') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3 d-flex justify-content-center">
                    <button type="submit" class="btn btn-dark w-75 p-3">Atualizar</button>
                </div>

                </form>
    @endif
</div>
</div>
</div>