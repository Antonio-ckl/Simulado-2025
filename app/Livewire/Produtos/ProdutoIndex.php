<?php

namespace App\Livewire\Produtos;

use App\Models\Produtos;
use Livewire\Component;
use Livewire\WithPagination;

class ProdutoIndex extends Component
{
    use WithPagination;
    public $search = '';
    public $perpage = 10;
    protected $queryString = [
        'search' => ['except' => ''],
        'perpage' => ['except' => 10],
    ];
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedPerpage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $produtos = Produtos::where(function ($query) {
            $query->where('nome', 'like', '%' . $this->search . '%')
                  ->orWhere('descricao', 'like', '%' . $this->search . '%');
        })->paginate($this->perpage);

        return view('livewire.produtos.produto-index', compact('produtos'));
    }

    public function delete($id)
    {
        $produtos = Produtos::findOrFail($id);
        $produtos->delete();
        session()->flash('message', 'Produto deletado com sucesso.');
    }
}
