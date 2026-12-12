@extends('layouts.app')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">rooms</h1>
        <p class="page-sub">{{ $rooms->count() }} - {{ Str::plural('room', $rooms->count()) }}</p>
    </div>
    <a href="{{ route('manager.rooms.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add rooms
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Price</th>
                    <th scope="col">Capacity</th>
                    <th scope="col">Number_Room</th>
                    <th scope="col">Floor_Name</th>
                    @if (Auth::user()->role==='admin')
                    <th scope="col">Manager Name</th>
                    @endif
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $i => $room)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>
                    <td>{{ $room->price}} $</td>
                    <td>{{ $room->capacity}}</td>
                    <td>{{ $room->number}}</td>
                    <td>{{ $room->floor->name  ?? ""}}</td>
                    @if (Auth::user()->role==='admin')
                    <td scope="col">{{ $room->creator->name ?? "" }}</td>
                    @endif
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('manager.rooms.show', $room->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if (Auth::user()->role ==='admin' || $room->created_by === Auth::id())

                            <a href="{{ route('manager.rooms.edit', $room->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="{{ route('manager.rooms.destroy', $room->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($room->name) }}? This cannot be undone.')">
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
                        No rooms yet. <a href="{{ route('manager.rooms.create') }}">Add the first room</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection