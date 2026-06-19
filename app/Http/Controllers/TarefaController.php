<?php

namespace App\Http\Controllers;
use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller {
    public function index(Request $request){
        $tarefas = Tarefa::orderBy('conclusao')->get();
        return view('tarefa/index', [
            'tarefas' => $tarefas,
        ]);
    }

    public function create(Request $request){
        if($request->isMethod('post')){
            $dados = $request->validate(['nota' => 'required|min:5',
            'imagem' => 'nullable|image',
            ]);
            
            $dados['conclusao'] = $request->has('conclusao') ? true : false;
            
            if($request->hasFile('imagem')){
                $dados['imagem'] = $request->file('imagem')->store('imagens', 'public');
            }

            Tarefa::create($dados);
            return redirect()->route('tarefa.index')->with('mensagem', 'Tarefa Criada Com Sucesso!');
        }
        return view('tarefa/create', [
            'tarefa' => null
        ]);
    }

    public function edit(Request $request, Tarefa $tarefa){
    if($request->isMethod('put')){
    $dados = $request->validate([
    'nota' => 'required|min:5' ,
    'imagem' => 'nullable|image'
    ]);

    if($request->hasFile('imagem')){
        if($tarefa->imagem){
            \Storage::disk('public')->delete($tarefa->imagem);
        }
        $dados['imagem'] = $request->file('imagem')->store('imagens', 'public');
    }

    $dados['conclusao'] = $request->has('conclusao') ? true : false;

    $tarefa->update($dados);
    return redirect()->route('tarefa.index')->with('mensagem', 'Tarefa atualizada');
}
        return view('tarefa.create', [
            'tarefa' => $tarefa,
        ]);
    }

    public function delete(Tarefa $tarefa){
        if(request()->isMethod('delete')){
            $tarefa->timestamps = false;
            $tarefa->delete();

            return redirect()->route('tarefa.index')->with('mensagem', 'Sentimentos Apagados Com Sucesso');
        }
        return view('tarefa.delete', [
            'tarefa' => $tarefa,
        ]);
    }
}
