@extends('layouts.app')

@section('title', 'Editar '.$product->name.' · Panel')

@section('content')
<div class="container y-section" style="max-width: 860px">
    <h1 class="y-section-title">Editar producto</h1>
    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="y-panel">
        @method('PUT')
        @include('admin.products._form')
    </form>
</div>
@endsection
