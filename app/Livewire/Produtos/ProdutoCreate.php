<?php

namespace App\Livewire\Produtos;

use App\Models\Produtos;
use Livewire\Component;

class ProdutoCreate extends Component
{

    public $nome;
    public $descricao;
    public $preco;
    public $estoque;
    public $quantidade_minima;

    protected $rules = [
        'nome' => 'required|string|max:100',
        'descricao' => 'required|string|max:50',
        'preco' => 'required|numeric|decimal:0,2|min:1',
        'estoque' => 'required|integer|min:0',
        'quantidade_minima' => 'required|integer|min:0',
    ];

    protected $messages = [
        'nome.required' => 'O campo nome é obrigatório.',
        'nome.max' => 'O campo nome deve ter no máximo 100 caracteres.',
        'nome.string' => 'O campo nome deve ser uma string.',
        'descricao.required' => 'O campo descrição é obrigatório.',
        'descricao.max' => 'O campo descrição deve ter no máximo 50 caracteres.',
        'descricao.string' => 'O campo descrição deve ser uma string.',
        'preco.required' => 'O campo preço é obrigatório.',
        'preco.numeric' => 'O campo preço deve ser um número.',
        'preco.min' => 'O campo preço deve ser no mínimo 1.',
        'estoque.required' => 'O campo estoque é obrigatório.',
        'estoque.integer' => 'O campo estoque deve ser um número inteiro.',
        'estoque.min' => 'O campo estoque deve ser no mínimo 0.',
        'quantidade_minima.required' => 'O campo quantidade mínima é obrigatório.',
        'quantidade_minima.integer' => 'O campo quantidade mínima deve ser um número inteiro.',
        'quantidade_minima.min' => 'O campo quantidade mínima deve ser no mínimo 0.',
    ];

    public function store(){
        $this->validate();

        Produtos::create([
            'nome'=> $this ->nome,
            'descricao'=>$this -> descricao,
            'preco'=>$this ->preco, 
            'estoque' => $this -> estoque,
            'quantidade_minima' => $this -> quantidade_minima   
        ]);
    
        session()->flash('message', 'Produto criado com sucesso.');
        return redirect()->route('produto.index');  
    }
    public function render()
    {
        return view('livewire.produtos.produto-create');
    }
}
