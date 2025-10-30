<div class="mt-5">
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mx-auto my-5 shadow-lg p-3 mb-5 bg-white rounded w-75">
        <h3 class="card-header d-flex justify-content-center">Cadastrar Movimentação</h3>

        <div class="card-body">
            <form wire:submit.prevent="store">

                <div class="mb-3">
                    <label for="produto" class="form-label">ID do Produto</label>

                    <select class="form-select" id="produto" wire:model.defer="produto">
                        <option hidden>Selecione um Produto</option>
                        @foreach ($produtos as $produto)
                            <option value={{ $produto->id }}> {{ $produto->id }} </option>
                        @endforeach
                    </select>
                    @error('produto')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tipo" class="form-label">Tipo</label>

                    <select class="form-select @error('tipo') is-invalid @enderror" id="tipo"
                        wire:model.defer="tipo">
                        <option hidden>Selecione o tipo de movimentação</option>
                        <option value="entrada">Entrada</option>
                        <option value="saida">Saida</option>
                    </select>

                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="quantidade" class="form-label">Quantidade</label>
                    <input type="quantidade" class="form-control" id="quantidade"
                        placeholder="Selecione a quantidade de produtos" wire:model.defer="quantidade">
                    @error('produto')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>



                <div class="mb-3 d-flex justify-content-center">
                    <button type="submit" class="btn btn-dark w-75 p-3">Cadastrar</button>
                </div>

            </form>
        </div>
    </div>
</div>
