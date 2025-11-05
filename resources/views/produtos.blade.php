@extends('layouts.main')

@section('title', 'Consultar produto')

@section('content')

<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">ID  </th>
      <th scope="col">Nome </th>
      <th scope="col">Fornecedor </th>
      <th scope="col">Preço </th>
      <th scope="col">Alterar</th>
      <th scope="col">Excluir</th>
      <th scope="col">Adicionar</th>
    </tr>
  </thead>
 @if(count($produtos) > 0)
  <tbody>
   @foreach ($produtos as $produto)
    <tr>
      <th scope="row">{{ produto->id }}</th>
      <td> {{ produto->nome }}</td>
      <td>{{ produto->fornecedor }}</td>
      <td>{{ produto->preço }}</td>
     <td><<ion-icon name="create-outline"></ion-icon></td>
    <td><ion-icon name="trash-outline"></ion-icon></td>
    <td><ion-icon name="person-add-outline"></ion-icon></td>
    </tr>
   @endforeach
  </tbody>
</table>
 @else
        <p>Nenhum produto encontrado.</p>
    @endif

@endsection