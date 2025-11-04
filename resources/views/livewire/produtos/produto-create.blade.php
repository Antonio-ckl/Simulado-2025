<div class="mt-5">
    <div class="container">

        <div class="d-flex align-items-center justify-content-center vh-100">
            
            <div class="mb-3;border-0; oppacity-100">
                <a href="{{ route('produto.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 style="font-family: Arial, Helvetica, sans-serif" >Cadastro Produto</h3>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="store">
                        
                        <div class="mb-3" style="margin: auto">
                            <label for="nome">Nome</label>
                            <input type="string" class="form-control" id="nome" name="nome"
                            placeholder="insira o nome do Produto" wire:model.defer="nome">
                            @error('nome')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3" style="margin: auto">
                            <label for="descricao" >Descricao</label>
                            <input type="string" class="form-control" id="descricao" name="descricao"
                            placeholder="insira a descricao " wire:model.defer="descricao">
                            @error('descricao')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3" style="margin: auto">
                            <label for="preco">Preço</label>
                            <input type="string" min="1" class="form-control" id="preco" name="preco"
                            placeholder="insira o Preço" wire:model.defer="preco">
                            @error('preco')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3" style="margin: auto">
                            <label for="estoque">Estoque</label>
                            <input type="number" min="0" class="form-control" id="estoque" name="estoque"
                            placeholder="insira o Estoque" wire:model.defer="estoque">
                        @error('estoque')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3" style="margin: auto">
                                <label for="quantidade_minima">Quantidade Minima</label>
                                <input type="number" min="0" class="form-control" id="quantidade_minima" name="quantidade_minima"
                                placeholder="insira a Quantidade Minima" wire:model.defer="quantidade_minima">
                                @error('quantidade_minima')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror   
                            </div>
                            
                            <div class="mb-2">
                                <button type="submit" class="btn btn-primary">Cadastrar</button>
                            </div>
                            
                        </div>
                    </form>
                </div>
                
            </div>
            
        </div>
    </div>
    </div>
    