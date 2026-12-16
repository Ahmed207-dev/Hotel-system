@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Floors</h1>
        <p class="page-sub">{{ $floors->count() }} - {{ Str::plural('floor', $floors->count()) }}</p>
    </div>
    <a href="{{ route('manager.floors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Floors
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">name</th>
                    <th scope="col">Room_number</th>
                    @if (Auth::user()->role==='admin')
                    <th scope="col">Manager Name</th>
                    @endif
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($floors as $i => $floor)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>
                    <td>{{ $floor->name}}</td>
                    <td>{{ $floor->room_number}}</td>
                    @if (Auth::user()->role==='admin')
                    <td scope="col">{{ $floor->creator->name ?? "" }}</td>
                    @endif
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('manager.floors.show', $floor->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if (Auth::user()->role ==='admin' || $floor->created_by === Auth::id())

                            <a href="{{ route('manager.floors.edit', $floor->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="{{ route('manager.floors.destroy', $floor->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($floor->name) }}? This cannot be undone.')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        No floors yet. <a href="{{ route('manager.floors.create') }}">Add the first floor</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    </div>
</div>

@endsection