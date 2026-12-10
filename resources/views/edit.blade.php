@extends('layouts.app')
@section('title', 'Trainers Edit')
@section('content')

<div class="container">
    <form class="form-group" method="POST" action="/trainers/{{ $trainer->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Nombre:</label>
            <input type="text" name="name" value="{{ $trainer->name }}" class="form-control">
            <label for="">Apellido:</label>
            <input type="text" name="apellido" value="{{ $trainer->apellido }}" class="form-control">
        </div>
        <div class="form-group">
            <label for="">Avatar:</label>
            <input type="file" name="avatar">
        </div>

        <button type="submit" class="btn btn-primary">Editar</button>
    </form>
</div>

@endsection
