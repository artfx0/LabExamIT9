@extends('app')

@section('content')
<h2 class="mb-4">Create New Character</h2>

<div class="card">
    <div class="card-body">
        <form action="/characters" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g., tung tung tung sahur" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ability</label>
                <input type="text" name="ability" class="form-control" placeholder="e.g., Eternal life" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="e.g., Italian mobs" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Character</button>
            <a href="/characters" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection