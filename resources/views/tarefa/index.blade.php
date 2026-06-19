@extends('tarefa/_base')

@section('conteudo')
    <img src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExang1OHhvZWQzbjF4eDVqZXd0eWxhbGIycXZxeTUyc2Y5eDRjYnR6ZiZlcD12MV9naWZzX3NlYXJjaCZjdD1n/VENYfkVWlADnJe1qd5/giphy.gif" alt="">
    <p>Bem-Vindo ao Tarefinhas!</p>

    <p><a href="{{ @route('tarefa.create') }}">Adicionar Tarefa</a></p>
    <br>
    <p><a href="{{ @route('tarefa.trash') }}">🚯🚮 Lixeira</a></p>
    <hr>
    <br>
    @if (session('mensagem'))
    
    <div>{{ session('mensagem') }}</div>
    <br>
    <img src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExcmo1ZjNodjdpcWU3OHNhN3RmZzZhNDI0NGw3NDd0YmhzZWtlc2h3MiZlcD12MV9naWZzX3NlYXJjaCZjdD1n/CHVMFN4MqYLYZC24Ex/giphy.gif" alt="">
    <br>
    <hr>
    @endif
    <h1>Suas Tarefas</h1>
    <hr>
    @foreach ($tarefas as $tarefa)
    
        <div 
        style="
        border: solid black 1px;
        background-color: @if ($tarefa['conclusao']) green @else red @endif; width:200px
        "
        > {{ $tarefa['nota'] }}
        <br>
        <br>
        @if($tarefa['imagem'])
        <img src='{{ asset('storage/' . $tarefa['imagem']) }}' alt="Imagem Top" width="200px">
        @endif
        <br>
        <br>
        Criada: {{ \Carbon\Carbon::parse($tarefa['created_at']) -> diffForHumans()}}

        @if ($tarefa['created_at'] != $tarefa ['updated_at'])
        <br>
        Editada: {{ \Carbon\Carbon::parse($tarefa['updated_at'])->diffForHumans() }}
        @endif
        <br>
        <br>
        <a href="{{ route('tarefa.edit', $tarefa['id']) }}">📝</a>
        <a href="{{ route('tarefa.delete', $tarefa['id']) }}">❌</a>
        <br>
        <br>
        </div>
        <br>
        <br>
        
        <hr>
    @endforeach
@endsection