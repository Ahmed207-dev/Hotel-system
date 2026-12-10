@extends("layouts.app")
@section('title', $reception->name)
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">reception details</h1>
        <p class="page-sub">{{ $reception->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reception.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to receptions
        </a>
        <a href="{{ route('admin.reception.edit', $reception->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="panel mx-auto" style="max-width: 720px;">
    <div class="panel-body d-flex flex-column flex-sm-row align-items-sm-center gap-4">
        @if ($reception->avater_image)
        <img style="width: 120px; height: 120px; object-fit: cover; border-radius: 20px;"
            src="{{ Storage::disk("public")->url($reception->avater_image) }}" alt="{{ $reception->name }}">
        @else
        <span class="avatar" style="width: 120px; height: 120px; border-radius: 20px; font-size: 2.5rem;">
            {{ strtoupper(substr($reception->name, 0, 1)) }}
        </span>
        @endif

        <div>
            <h2 class="h4 fw-bold mb-1">{{ $reception->name }}</h2>
            <div class="text-muted">{{ $reception->email }}</div>
        </div>
    </div>

    <div style="border-top: 1px solid var(--line);">
        <dl class="row m-0">
            <dt class="col-sm-4 text-muted fw-normal px-4 pt-3 pb-2">Email</dt>
            <dd class="col-sm-8 px-4 pt-sm-3 pb-2 m-0">{{ $reception->email }}</dd>

            <dt class="col-sm-4 text-muted fw-normal px-4 py-2">National_id</dt>
            <dd class="col-sm-8 px-4 py-2 m-0">{{ $reception->national_id }}</dd>

        </dl>
    </div>
</div>
@endsection