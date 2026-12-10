@extends("layouts.app")
@section('title', 'Receptions')
@section("content")

<div class="page-header">
    <div>
        <h1 class="page-title">Receptions</h1>
        <p class="page-sub">{{ $receptions->count() }} registered {{ Str::plural('reception', $receptions->count()) }}</p>
    </div>
    <a href="{{ route('admin.reception.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add reception
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Reception</th>
                    <th scope="col">National_id</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($receptions as $i => $reception)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($reception->avater_image)
                            <img class="thumb" src="{{ Storage::disk('public')->url($reception->avater_image) }}"
                                alt="{{ $reception->name }}">
                            @else
                            <span class="avatar">{{ strtoupper(substr($reception->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $reception->name }}</div>
                                <div class="small text-muted">{{ $reception->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $reception->national_id ?: '—' }}</td>


                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.reception.show', $reception->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.reception.edit', $reception->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="{{ route('admin.reception.destory', $reception->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($reception->name) }}? This cannot be undone.')">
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
                        No receptions yet. <a href="{{ route('admin.reception.create') }}">Add the first reception</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



@endsection