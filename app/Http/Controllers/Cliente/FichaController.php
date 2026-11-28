<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anamnese;

class FichaController extends Controller
{
   /*
|--------------------------------------------------------------------------
| VISUALIZAR FICHA
|--------------------------------------------------------------------------
*/

public function index()
{
    $user = Auth::user();
    $cliente = $user->cliente;

    $anamnese = Anamnese::where(
        'cliente_id',
        $cliente->id
    )->first();

    return view(
        'cliente.perfil.anamnese.ficha',
        compact('user', 'cliente', 'anamnese')
    );
}

/*
|--------------------------------------------------------------------------
| EDITAR FICHA
|--------------------------------------------------------------------------
*/

public function edit()
{
    $user = Auth::user();
    $cliente = $user->cliente;

    $anamnese = Anamnese::where(
        'cliente_id',
        $cliente->id
    )->first();

    return view(
        'cliente.perfil.anamnese.edit',
        compact('user', 'cliente', 'anamnese')
    );
}

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $cliente = Auth::user()->cliente;

        if ($cliente->anamnese) {
            return redirect()
                ->route('cliente.perfil.anamnese.index');
        }

        $dados = $this->validarFicha($request);

        $dados = $this->tratarCheckboxes(
            $request,
            $dados
        );

        $dados['cliente_id'] = $cliente->id;

        Anamnese::create($dados);

        return redirect()
            ->route('cliente.perfil.show')
            ->with('sucesso', 'Ficha de anamnese salva com sucesso!');
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $cliente = Auth::user()->cliente;

        $anamnese = Anamnese::where(
            'cliente_id',
            $cliente->id
        )->firstOrFail();

        $dados = $this->validarFicha($request);

        $dados = $this->tratarCheckboxes(
            $request,
            $dados
        );

        $anamnese->update($dados);

        return redirect()
            ->route('cliente.perfil.show')
            ->with('sucesso', 'Ficha de anamnese atualizada com sucesso!');
    }

    
    };