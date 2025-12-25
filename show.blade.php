@extends('layouts.admin-layout')
@section('title', 'Meals')
@section('content')
<div class="card" style="width: 18rem;">
  <img src="{{ asset('storage/'.$meal->image) }}" width="287" height="160px">
  <div class="card-body">
    <h2>{{$meal->name}}</h2>
    <p>{{ $meal->description }}</p>
    <p>Price: {{ $meal->price }}</p>
    <p>Category: {{ $meal->category->name }}</p>
    <a href="{{ route('meals.index') }}" class="btn btn-secondary">Back</a>
  </div>
</div>
@endsection

 