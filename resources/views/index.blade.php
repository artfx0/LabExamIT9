@extends('app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Characters</h2>
    <a href="/characters/create" class="btn btn-success">+ Create Character</a>
</div>

@if(isset($characters) && count($characters) > 0)
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Ability</th>
                <th>Description</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($characters as $character)
            <tr>
                <td><strong>{{ $character->name }}</strong></td>
                <td>{{ $character->ability }}</td>
                <td>{{ $character->description }}</td>
                <td>
                    <a href="/characters/{{ $character->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/characters/{{ $character->id }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this character?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div class="alert alert-info">No characters yet. Create your first character!</div>
@endif
@endsection