@extends('layouts.app')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">rooms</h1>
    </div>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Price</th>
                    <th scope="col">Capacity</th>
                    <th scope="col">Number_Room</th>
                    <th scope="col">Floor_Name</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rooms as $i => $room )
                
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>
                    <td>{{ $room->price}} $</td>
                    <td>{{ $room->capacity}}</td>
                    <td>{{ $room->number}}</td>
                    <td>{{ $room->floor->name  ?? ""}}</td>
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('client.show', $room->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="Show">
                               Make Reservations
                            </a>
                        </div>
                    </td>
            </tr>
                  @endforeach 
            </tbody>
        </table>
    </div>
</div>


@endsection