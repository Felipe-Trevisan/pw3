@extends('tarefa/_base')

@section('conteudo')
    <img src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExZDZjNTdtdTJnc3NrdDR1bTcxZTk3aG9zdXAzdTdiNzJ4bjFmNzJ2NCZlcD12MV9naWZzX3NlYXJjaCZjdD1n/XeQ5g2yEomEHiv2AfO/giphy.gif" alt="">
    <br>
    <br>
    <br>
    <hr>
    <br>
    <br>
    @if ($errors->any())
    <div style="color:red">
        <ul>
            @foreach ($errors->all() as $erro)
            <li>
                {{ $erro }}
                <h1>Sheldon Lee Cooper You Dog</h1>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="post" action="{{ isset($tarefa) ? route('tarefa.edit', $tarefa['id']) : route('tarefa.create') }}" enctype="multipart/form-data">
        @csrf

    @if (isset($tarefa))
    @method('PUT')
    @endif

        Tarefa: <textarea name="nota">{{ old('nota', $tarefa['nota'] ?? '') }}</textarea>
        <br>
        <br>
        Imagem: <input type="file" name="imagem">
        <br>
        <br>
        Está concluído:<input type="checkbox" value="{{ old('conclusao', $tarefa['conclusao'] ?? '')}}" name="conclusao">
        <br>
        <br>
        <input type="submit" value="Gravar">
        <br>
    </form>
    <p><a href="{{ @route('tarefa.index') }}">Cancelar</a></p>
@endsection