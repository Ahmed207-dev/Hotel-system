<div class="page-header">
    <div>
        <h1 class="page-title">{{ isset($client) ? 'Edit client' : 'New client' }}</h1>
        <p class="page-sub">{{ isset($client) ? 'Update the client details below' : 'Fill in the details to add a client' }}</p>
    </div>
    <a href="{{ route('manager.clients.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to clients
    </a>
</div>

<form class="panel mx-auto" style="max-width: 820px;" method="post"
    action="{{  isset($client) ? route("manager.clients.update",$client->id) : route("manager.clients.store")}}"
    enctype="multipart/form-data">
    @csrf
    <div class="panel-body">
        <div class="row g-4">

            <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old("name",$client?->name ?? "") }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1"
                    aria-describedby="emailHelp" name="email" value="{{ old("email",$client?->email ?? "") }}">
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
                    @if (isset($client) && $client->avater_image)
                    <img id="avatarPreview" class="thumb" style="width:52px;height:52px;object-fit:cover;border-radius:12px;"
                        src="{{ Storage::disk('public')->url($client->avater_image) }}" alt="">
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
                <label for="country" class="form-label">Country</label>
                <select class="form-select @error('country') is-invalid @enderror" name="country" id="country">
                    @foreach ($countries as $country)
                    <option value="{{ $country }}" {{ old('country', $client->country ?? '') == $country ? 'selected' : '' }}>
                        {{ $country }}
                    </option>
                    @endforeach
                </select>
                @error('country')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-select @error('gender') is-invalid @enderror" name="gender" id="gender">
                    <option value="Male" {{ old('gender', $client->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $client->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="number" class="form-label">Mobile Number</label>
                <input type="tel" class="form-control @error('number') is-invalid @enderror" placeholder="01xxxxxxxxx"
                    id="number" name="number" value="{{ old("number",$client->number ?? "") }}">
                @error('number')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="panel-body d-flex justify-content-end gap-2" style="border-top: 1px solid var(--line);">
        <a href="{{ route('manager.clients.index') }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary">{{ isset($client) ? 'Update client' : 'Create client' }}</button>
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