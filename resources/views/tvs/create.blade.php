@extends('layout')

@section('content')
<h1>Create a New Tv</h1>
<form method="POST" action="{{route('tvs.store')}}">
    @csrf
<div class="form-group">
    <label for="brand">Brand</label>
    <input type="text" name="brand" class="form-control" id="brand" placeholder="Enter Tv brand">
</div>
<div class="form-group">
    <label for="brand">Model</label>
    <input type="text" name="model" class="form-control" id="model" placeholder="Enter Tv model">
</div>
<button type="submit" class="btn btn-primary">Submit</button>
</form>
<a href="{{ route('tvs.index') }}">Back to the list</a>
@endsection