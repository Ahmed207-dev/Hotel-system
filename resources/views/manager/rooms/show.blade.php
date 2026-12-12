    @extends("layouts.app")
    @section('title', $room->name)
    @section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">room details</h1>
            <p class="page-sub">{{ $room->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('manager.rooms.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to room
            </a>
            <a href="{{ route('manager.rooms.edit', $room->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
        </div>
    </div>

    <div class="panel mx-auto" style="max-width: 720px;">
        <div style="border-top: 1px solid var(--line);">
            <dl class="row m-0">
                <dt class="col-sm-4 text-muted fw-normal px-4 pt-3 pb-2">Price</dt>
                <dd class="col-sm-8 px-4 pt-sm-3 pb-2 m-0">{{ $room->price }} $</dd>

                <dt class="col-sm-4 text-muted fw-normal px-4 py-2">Capacity</dt>
                <dd class="col-sm-8 px-4 py-2 m-0">{{ $room->capacity  }}</dd>

                <dt class="col-sm-4 text-muted fw-normal px-4 py-2">Number</dt>
                <dd class="col-sm-8 px-4 py-2 m-0">{{ $room->number  }}</dd>

            </dl>
        </div>
    </div>
    @endsection