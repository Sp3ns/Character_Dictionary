{{-- resources/views/characters/edit.blade.php --}}
@extends('layout.app')

@section('content')
    <h1>Edit Character</h1>
    
    @if($errors->any())
        <div class="error-list">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('characters.update', $character) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $character->name) }}" required>
        </div>
        
        <div class="form-group">
            <label for="power">Power</label>
            <input type="text" id="power" name="power" value="{{ old('power', $character->power) }}" required>
        </div>
        
        <div class="form-group">
            <label for="universe">Universe</label>
            <input type="text" id="universe" name="universe" value="{{ old('universe', $character->universe) }}" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Character</button>
        <a href="{{ route('characters.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection