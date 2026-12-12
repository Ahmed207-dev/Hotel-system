<div class="page-header">
    <div>
        <h1 class="page-title">{{ isset($floor) ? 'Edit floor' : 'New floor' }}</h1>
        <p class="page-sub">{{ isset($floor) ? 'Update the floor details below' : 'Fill in the details to add a floor' }}</p>
    </div>
    <a href="{{ route('manager.floors.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to floors
    </a>
</div>

<form class="panel mx-auto" style="max-width: 820px;" method="post"
    action="{{  isset($floor) ? route("manager.floors.update",$floor->id) : route("manager.floors.store")}}"
    enctype="multipart/form-data">
    @csrf
    <div class="panel-body">
        <div class="row g-4">

            <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old("name",$floor?->name ?? "") }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="panel-body d-flex justify-content-end gap-2" style="border-top: 1px solid var(--line);">
                <a href="{{ route('manager.floors.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ isset($floor) ? 'Update floor' : 'Create floor' }}</button>
            </div>
</form>