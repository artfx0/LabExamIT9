@extends('app')

@section('content')
<h2 class="mb-4">Edit Character</h2>

<div class="card">
    <div class="card-body">
        <form action="/characters/{{ $character->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ $character->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ability</label>
                <input type="text" name="ability" class="form-control" value="{{ $character->ability }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required>{{ $character->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning">Update Character</button>
            <a href="/characters" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection