<div class="page-header">
    <div>
        <h1 class="page-title">{{ isset($reception) ? 'Edit reception' : 'New reception' }}</h1>
        <p class="page-sub">{{ isset($reception) ? 'Update the reception details below' : 'Fill in the details to add a reception' }}</p>
    </div>
    <a href="{{ route('admin.reception.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to receptions
    </a>
</div>

<form class="panel mx-auto" style="max-width: 820px;" method="post"
    action="{{  isset($reception) ? route("admin.reception.update",$reception->id) : route("admin.reception.store")}}"
    enctype="multipart/form-data">
    @csrf

    <div class="panel-body">
        <div class="row g-4">

            <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old("name",$reception?->name ?? "") }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1"
                    aria-describedby="emailHelp" name="email" value="{{ old("email",$reception?->email ?? "") }}">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                    id="exampleInputPassword1" name="password">
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="avater_image" class="form-label">Avatar image</label>
                <div class="d-flex align-items-center gap-3">
                    @if (isset($reception) && $reception->avater_image)
                    <img id="avatarPreview" class="thumb" style="width:52px;height:52px;object-fit:cover;border-radius:12px;"
                        src="{{ Storage::disk('public')->url($reception->avater_image) }}" alt="">
                    @else
                    <img id="avatarPreview" class="thumb d-none" style="width:52px;height:52px;object-fit:cover;border-radius:12px;" alt="">
                    @endif
                    <input type="file" class="form-control @error('avater_image') is-invalid @enderror"
                        id="avater_image" name="avater_image" accept="image/*">
                </div>
                @error('avater_image')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="national_id" class="form-label">National_id</label>
                <input type="text" class="form-control @error('national_id') is-invalid @enderror" id="national_id" name="national_id"
                    value="{{ old("national_id",$reception?->national_id ?? "") }}">
                @error('national_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


        </div>
    </div>

    <div class="panel-body d-flex justify-content-end gap-2" style="border-top: 1px solid var(--line);">
        <a href="{{ route('admin.reception.index') }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary">{{ isset($reception) ? 'Update reception' : 'Create reception' }}</button>
    </div>
</form>

@push('scripts')
<script>
    // UI only: preview the chosen avatar before uploading
    document.getElementById('avater_image')?.addEventListener('change', function() {
        const img = document.getElementById('avatarPreview');
        const file = this.files[0];
        if (!file) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
    });
</script>
@endpush