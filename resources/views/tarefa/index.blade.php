@extends('tarefa/_base.blade.php')

@section('conteudo')
    <img src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExang1OHhvZWQzbjF4eDVqZXd0eWxhbGIycXZxeTUyc2Y5eDRjYnR6ZiZlcD12MV9naWZzX3NlYXJjaCZjdD1n/VENYfkVWlADnJe1qd5/giphy.gif" alt="">
    <p>Bem-Vindo ao Tarefinhas!</p>

    <p><a href="{{ @route('tarefa.create') }}">Adicionar Nota</a></p>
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
    @foreach ($notas as $nota)
        <div> {{ $nota['nota'] }}
        <br>
        <br>
        @if($nota['imagem'])
        <img src='{{ asset('storage/' . $nota['imagem']) }}' alt="Imagem Top" width="200px">
        @endif
        <br>
        <br>
        Criada: {{ \Carbon\Carbon::parse($nota['created_at']) -> diffForHumans()}}

        @if ($nota['created_at'] != $nota ['updated_at'])
        <br>
        Editada: {{ \Carbon\Carbon::parse($nota['updated_at'])->diffForHumans() }}
        @endif

        <br>
        <br>
        <a href="{{ route('tarefa.edit', $nota['id']) }}">📝</a>
        <a href="{{ route('tarefa.delete', $nota['id']) }}">❌</a>
        <br>
        <br>
        </div>
        <br>
        <br>
        
        <hr>
    @endforeach
@endsection