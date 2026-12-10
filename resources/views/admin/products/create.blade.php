@extends('layouts.app')

@section('title', 'Nuevo producto · Panel')

@section('content')
<div class="container y-section" style="max-width: 860px">
    <h1 class="y-section-title">Nuevo producto</h1>
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="y-panel">
        @include('admin.products._form')
    </form>
</div>
@endsection
