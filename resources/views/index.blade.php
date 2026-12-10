@extends('layouts.app')
@section('title', 'trainers')
@section('content')
<div class="container">
    <p>Listado de trainers</p>
    <a href="/trainers/create" class="btn btn-success">Nuevo trainer</a>
    <div class="row">
        @foreach($trainers as $trainer)
            <div class="col-sm">
                <div class="card text-center" style="width: 18rem; margin-top: 70px;">
                    <img style="height: 100px; width: 100px;
                    background-color: #EFEFEF; margin: 20px;
                    " class="card-img-top rounded-circle mx-auto d-block"
                    src="{{ asset('images/'.$trainer->avatar) }}" alt="">
                    <div class="card-body">
                        <h5 class="card-title">{{ $trainer->name }} {{ $trainer->apellido }}</h5>
                        <p class="card-text">Some quick example text to
                            build on the card title and make up the bulk of the
                            card's content.</p>
                        <a href="/trainers/{{ $trainer->id }}" class="btn btn-secondary">
                            Mostrar...</a>
                        <a href="/delete/{{ $trainer->id }}" class="btn btn-primary">
                            Delete...</a>
                        <form action="/trainers/{{ $trainer->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
