@csrf

<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label fw-bold">Nombre</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="category" class="form-label fw-bold">Categoría</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            @foreach (config('yeyos.categories') as $key => $label)
                <option value="{{ $key }}" {{ old('category', $product->category ?? 'pizzas') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-bold">Descripción</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <span class="form-label fw-bold d-block">Precios</span>
        <p class="text-muted small mb-2">Para pizzas llena los tamaños que ofrezcas. Para bebidas, entradas y postres usa el precio único.</p>
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <label for="price" class="form-label small">Precio único</label>
                <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            @foreach (config('yeyos.sizes') as $key => $label)
                <div class="col-6 col-md-3">
                    <label for="price_{{ $key }}" class="form-label small">{{ $label }}</label>
                    <input type="number" step="0.01" min="0" id="price_{{ $key }}" name="price_{{ $key }}" value="{{ old('price_'.$key, $product->{'price_'.$key}) }}" class="form-control @error('price_'.$key) is-invalid @enderror">
                    @error('price_'.$key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label fw-bold">Foto (opcional)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="" class="y-thumb mt-2" style="width:96px;height:96px">
            <div class="form-text">Si subes otra foto, reemplaza esta.</div>
        @endif
    </div>

    <div class="col-md-6 d-flex flex-column justify-content-end gap-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" value="1" {{ old('active', $product->exists ? $product->active : true) ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Visible en el menú</label>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="featured" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}>
            <label class="form-check-label" for="featured">Mostrar como favorita en la portada</label>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-brand">Guardar</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Cancelar</a>
</div>
