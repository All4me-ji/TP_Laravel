@extends(’layouts.app’)

@section(’content’)

<div class="d-flex justify-content-between mb-3">
    <h2>Liste des produits</h2>
    <a href="{{route(’products.create’)}}" class="btn btn-primary"> Ajouter un produit</a>
</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">
        <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prix</th>
        <th>Quantite</th>
        <th>Actions</th>
        </tr>
    </thead>
    
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{$product->id}}</td>
                <td>{{$product->name}}</td>
                <td>{{$product->price}}DH</td>
                <td>{{$product->quantity}}</td>
                <td>

                    <a href="{{route(’products.show’,$product)}}" 
                    class="btn btn-info btn-sm">
                    Voir
                    </a>

                    <a href="{{route(’products.edit’,$product)}}" 
                    class="btn btn-warning btn-sm">
                    Modifier
                    </a>
                    <form action="{{route(’products.destroy’,$product)}}" 
                        method="POST" class="d-inline">

                            @csrf
                            @method(’DELETE’)
                        <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm(’Supprimer ?’)">
                        Supprimer
                        </button>
                    </form>
                </td>
            </tr>
    @empty
            <tr>
                <td colspan="5" class="text-center">
                Aucun produit disponible
                </td>
            </tr>
    @endforelse
    </tbody>
</table>            
@endsection