@extends('layouts.app')
@section('page_title', $product->exists ? 'Edit Product' : 'Add Product')
@section('content')
<form class="card form-card" method="post" action="{{ $product->exists ? route('products.update',$product) : route('products.store') }}">@csrf @if($product->exists) @method('PUT') @endif
<div class="form-grid">
<div class="field"><label>Name</label><input class="input" name="name" value="{{ old('name',$product->name) }}" required></div>
<div class="field"><label>SKU</label><input class="input" name="sku" value="{{ old('sku',$product->sku) }}" required></div>
<div class="field"><label>Category</label><input class="input" name="category" value="{{ old('category',$product->category) }}" placeholder="Cakes / Bread / Pastries" required></div>
<div class="field"><label>Supplier</label><select name="supplier_id"><option value="">No supplier</option>@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id',$product->supplier_id)==$s->id)>{{ $s->name }}</option>@endforeach</select></div>
<div class="field"><label>Selling Price</label><input class="input" type="number" step="0.01" name="price" value="{{ old('price',$product->price) }}" required></div>
<div class="field"><label>Cost</label><input class="input" type="number" step="0.01" name="cost" value="{{ old('cost',$product->cost) }}" required></div>
<div class="field"><label>Stock</label><input class="input" type="number" name="stock" value="{{ old('stock',$product->stock ?? 0) }}" required></div>
<div class="field"><label>Reorder Level</label><input class="input" type="number" name="reorder_level" value="{{ old('reorder_level',$product->reorder_level ?? 5) }}" required></div>
<div class="field" style="grid-column:1/-1"><label>Description</label><textarea name="description">{{ old('description',$product->description) }}</textarea></div>
<label><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active ?? true))> Active product</label>
</div><br><button class="btn btn-primary">Save Product</button> <a class="btn btn-soft" href="{{ route('products.index') }}">Back</a></form>
@endsection
