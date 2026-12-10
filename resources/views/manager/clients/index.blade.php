@extends('layouts.app')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Clients</h1>
        <p class="page-sub">{{ $clients->count() }} registered {{ Str::plural('client', $clients->count()) }}</p>
    </div>
    <a href="{{ route('manager.clients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add client
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Client</th>
                    <th scope="col">Country</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Mobile</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clients as $i => $client)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($client->avater_image)
                            <img class="thumb" src="{{ Storage::disk('public')->url($client->avater_image) }}"
                                alt="{{ $client->name }}">
                            @else
                            <span class="avatar">{{ strtoupper(substr($client->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $client->name }}</div>
                                <div class="small text-muted">{{ $client->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $client->country ?: '—' }}</td>

                    <td>
                        @if ($client->gender)
                        <span class="badge badge-soft px-2 py-1">{{ ucfirst($client->gender) }}</span>
                        @else
                        —
                        @endif
                    </td>

                    <td>{{ $client->number ?: '' }}</td>

                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('manager.clients.show', $client->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('manager.clients.edit', $client->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="{{ route('manager.clients.destory', $client->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($client->name) }}? This cannot be undone.')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        No clients yet. <a href="{{ route('manager.clients.create') }}">Add the first client</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection