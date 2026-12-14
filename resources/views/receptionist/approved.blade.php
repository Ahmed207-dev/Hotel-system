@extends('layouts.app')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">users</h1>
        <p class="page-sub">{{ $users->count() }} registered {{ Str::plural('client', $users->count()) }}</p>
    </div>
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
                    @if(Auth::user()->role==='admin')
                    <th scope="col">Receptionist Name</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $i => $user)
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($user->avater_image)
                            <img class="thumb" src="{{ Storage::disk('public')->url($user->avater_image) }}"
                                alt="{{ $user->name }}">
                            @else
                            <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="small text-muted">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $user->country ?: '—' }}</td>

                    <td>
                        <span class="badge badge-soft px-2 py-1">{{ ucfirst($user->gender) ?? "" }}</span>                    
                    </td>

                    <td>{{ $user->number ?: '' }}</td>
                   @if(Auth::user()->role==='admin')
                    <td scope="col"> {{ $user->reception->name ?? "" }} </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        No users yet
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



@endsection