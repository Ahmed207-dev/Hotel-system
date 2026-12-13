@extends("layouts.app")

@section('content')
<div class="mx-auto d-flex flex-column gap-4" style="max-width: 820px;">

    {{-- Room info --}}
    <div class="row g-3">
        <div class="col-sm-4">
            <div class="panel panel-body d-flex align-items-center gap-3 h-100">
                <span class="avatar"><i class="bi bi-currency-dollar fs-5"></i></span>
                <div>
                    <div class="small text-muted">Price</div>
                    <div class="fw-bold fs-5">{{ $room->price }} $</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="panel panel-body d-flex align-items-center gap-3 h-100">
                <span class="avatar"><i class="bi bi-people fs-5"></i></span>
                <div>
                    <div class="small text-muted">Capacity</div>
                    <div class="fw-bold fs-5">{{ $room->capacity }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="panel panel-body d-flex align-items-center gap-3 h-100">
                <span class="avatar"><i class="bi bi-door-closed fs-5"></i></span>
                <div>
                    <div class="small text-muted">Number</div>
                    <div class="fw-bold fs-5">{{ $room->number }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form class="panel" method="post"
        action="{{ route('client.store',$room->id) }}">
        @csrf

        <div class="panel-body">
            <div class="col-md-6">
                <label for="accompany_number" class="form-label">Accompany number</label>
                <input type="number" min="0" class="form-control @error('accompany_number') is-invalid @enderror"
                    id="accompany_number" name="accompany_number"
                    value="{{ old("accompany_number",$room?->accompany_number ?? "") }}">
                @error('accompany_number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="panel-body d-flex justify-content-end gap-2" style="border-top: 1px solid var(--line);">
            <a href="{{ route('client.index') }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"> Create Reservations </button>
        </div>
    </form>
</div>
@endsection