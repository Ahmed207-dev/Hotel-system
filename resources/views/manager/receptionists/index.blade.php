@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Receptionists</h1>
        <p class="page-sub">{{ $receptionists->count() }} registered {{ Str::plural('client', $receptionists->count()) }}</p>
    </div>
    <a href="{{ route('manager.receptionists.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add receptionists
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Receptionists</th>
                    <th scope="col">Created_at</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($receptionists as $i => $receptionist)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($receptionist->avater_image)
                            <img class="thumb" src="{{ Storage::disk('public')->url($receptionist->avater_image) }}"
                                alt="{{ $receptionist->name }}">
                            @else
                            <span class="avatar">{{ strtoupper(substr($receptionist->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $receptionist->name }}</div>
                                <div class="small text-muted">{{ $receptionist->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $receptionist->created_at->format('Y-m-d') ?: '' }}</td>

                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('manager.receptionists.show', $receptionist->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('manager.receptionists.edit', $receptionist->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="{{ route('manager.receptionists.destory', $receptionist->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($receptionist->name) }}? This cannot be undone.')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <a href="{{ route('manager.receptionists.edit', $receptionist->id) }}"
                                class="btn btn-sm btn-outline-primary" title="block">
                                <i class="bi bi-ban"></i>
                            </a>


                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        No receptionists yet. <a href="{{ route('manager.receptionists.create') }}">Add the first receptionist</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection