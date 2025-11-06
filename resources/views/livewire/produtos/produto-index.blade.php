<div>
    <div class="container mt-5">
        <div class="row mb-3">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h2 style="font-family: Arial, Helvetica, sans-serif">Lista de Produtos</h2>
                <a href="{{ route('produto.create') }}" class="btn btn-primary">Cadastrar Produto</a>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Pesquisar Produto..."
                        wire:model.live="search">
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <select class="form-select w-auto" wire:model.live="perpage">
                        <option value="5">5 por página</option>
                        <option value="10">10 por página</option>
                        <option value="25">25 por página</option>
                        <option value="50">50 por página</option>
                    </select>

                </div>
            </div>
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Preço</th>
                                <th>Estoque</th>
                                <th>Quantidade Mínima</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produtos as $p)
                                <tr>
                                    <td>{{ $p->id }}</td>
                                    <td>{{ $p->nome }}</td>
                                    <td>{{ $p->descricao }}</td>
                                    <td>{{ $p->preco }}</td>
                                    <td>{{ $p->estoque }}
                                        @if ($p->estoque <= 0)
                                            <span class="badge bg-danger">Sem Estoque</span>
                                        @elseif ($p->estoque <= $p->quantidade_minima)
                                            <span class="badge bg-warning">Estoque Baixo</span>
                                        @endif
                                    </td>
                                    <td>{{ $p->quantidade_minima }}</td>
                                    <td> <a href="{{ route('produto.edit', $p->id) }}"
                                            class="btn btn-warning btn-sm">Editar</a>
                                        <button wire:click='delete({{ $p->id }})' class="btn btn-sm btn-danger"
                                            wire:confirm='tem certeza que deseja deletar este produto?'><i>Deletar</i></button>
                                    </td>
                                    </td>
                            @endforeach
                        </tbody>
                    </table>

                </div>

            </div>

        </div>
    </div>
</div>
