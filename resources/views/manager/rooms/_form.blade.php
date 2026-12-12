<div class="page-header">
    <div>
        <h1 class="page-title">{{ isset($room) ? 'Edit room' : 'New room' }}</h1>
        <p class="page-sub">{{ isset($room) ? 'Update the room details below' : 'Fill in the details to add a room' }}</p>
    </div>
    <a href="{{ route('manager.rooms.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to rooms
    </a>
</div>

<form class="panel mx-auto" style="max-width: 820px;" method="post"
    action="{{  isset($room) ? route("manager.rooms.update",$room->id) : route("manager.rooms.store")}}"
    enctype="multipart/form-data">
    @csrf
    <div class="panel-body">
        <div class="row g-4">

            <div class="col-md-6">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price"
                    value="{{ old("price",$room?->price ?? "") }}">
                @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity"
                    value="{{ old("capacity",$room?->capacity ?? "") }}">
                @error('capacity')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="number" class="form-label">number</label>
                <input type="number" class="form-control @error('number') is-invalid @enderror" id="number" name="number"
                    value="{{ old("number",$room?->number ?? "") }}">
                @error('number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="floor_id" class="form-label">Floor</label>
                <select name="floor_id" id="floor_id" class="form-control @error('floor_id') is-invalid @enderror">
                    <option value="" disabled selected>Select a floor</option>
                    @foreach ($floors as $floor)
                    <option value="{{ $floor->id }}" @selected(old('floor_id', $room->floor_id ?? '') == $floor->id)>
                        {{ $floor->name }}
                    </option>
                    @endforeach
                </select>
                @error('floor_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="panel-body d-flex justify-content-end gap-2" style="border-top: 1px solid var(--line);">
                <a href="{{ route('manager.rooms.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ isset($room) ? 'Update room' : 'Create room' }}</button>
            </div>
</form>