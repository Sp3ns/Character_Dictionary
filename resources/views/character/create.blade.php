{{-- resources/views/character/create.blade.php --}}
@extends('layout.app')

@section('content')
<h2>Create Character</h2>

@if($errors->any())
<ul>
    @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
</ul>
@endif

<form method="POST" action="{{ route('characters.store') }}">
    @csrf
    
    <label>Character Name</label>
    <input type="text" name="name" value="{{ old('name') }}">
    
    <label>Power</label>
    <input type="text" name="power" value="{{ old('power') }}">
    
    <label>Universe</label>
    <input type="text" name="universe" value="{{ old('universe') }}">
    
    <button type="submit">Save</button>
</form>

<a href="{{ route('characters.index') }}">Back to List</a>

@endsection