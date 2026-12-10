@extends("layouts.app")
@section('title', 'Managers')
@section("content")

<div class="page-header">
    <div>
        <h1 class="page-title">Managers</h1>
        <p class="page-sub">{{ $managers->count() }} registered {{ Str::plural('manager', $managers->count()) }}</p>
    </div>
    <a href="{{ route('admin.managers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add manager
    </a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Manager</th>
                    <th scope="col">National_id</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($managers as $i => $manager)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($manager->avater_image)
                            <img class="thumb" src="{{ Storage::disk('public')->url($manager->avater_image) }}"
                                alt="{{ $manager->name }}">
                            @else
                            <span class="avatar">{{ strtoupper(substr($manager->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $manager->name }}</div>
                                <div class="small text-muted">{{ $manager->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $manager->national_id ?: '—' }}</td>


                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.managers.show', $manager->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.managers.edit', $manager->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="post" action="{{ route('admin.managers.destory', $manager->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($manager->name) }}? This cannot be undone.')">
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
                        No managers yet. <a href="{{ route('admin.managers.create') }}">Add the first manager</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection