{{-- resources/views/characters/index.blade.php --}}
@extends('layout.app')

@section('content')
    <h1>Character Dictionary</h1>
    
    <a href="{{ route('characters.create') }}" class="btn btn-primary" style="margin-bottom: 20px;">Add New Character</a>
    
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="character-list">
        @forelse($characters as $character)
            <div class="character-item">
                <div class="character-info">
                    <div class="character-name">{{ $character->name }}</div>
                    <div class="character-details">
                        <strong>Power:</strong> {{ $character->power }}<br>
                        <strong>Universe:</strong> {{ $character->universe }}
                    </div>
                </div>
                <div class="character-actions">
                    <a href="{{ route('characters.edit', $character) }}" class="btn btn-primary action-btn">Edit</a>
                    <form action="{{ route('characters.destroy', $character) }}" method="POST" class="action-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger action-btn" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p>No characters found. Create your first character!</p>
        @endforelse
    </div>
@endsection