@extends('layouts.app')
@section('content')

<div class="page-header">
<h1>My-Reservation</h1>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">#</th>
                    <th scope="col">Paid_Price</th>
                    <th scope="col">Accompany Number</th>
                    <th scope="col">Room Number</th>
                    @if (Auth::user()->role ==='admin')
                    <th scope="col">Client Name</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($Reservations as $i => $Reservation )
                
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>
                    <td>{{ $Reservation->paid_price }} $</td>
                    <td>{{ $Reservation->accompany_number}}</td>
                    <td>{{ $Reservation->room->number}}</td>
                    @if (Auth::user()->role ==='admin')
                    <th scope="col">{{ $Reservation->client->name }}</th>
                    @endif
            </tr>
                  @endforeach 
            </tbody>
        </table>
    </div>
</div>


@endsection