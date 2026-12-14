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
                     <th scope="col">Client Name</th>
                    <th scope="col">Paid_Price</th>
                    <th scope="col">Accompany Number</th>
                    <th scope="col">Room Number</th>
                    @if (auth()->user()->role==='admin')
                    <th scope="col">Receptionist Name</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($Reservations as $i => $Reservation )
                
                <tr>
                    <th scope="row" class="text-muted fw-normal">{{ $i + 1 }}</th>
                    <td scope="row" >{{ $Reservation->client->name }}</td>
                    <td scope="row" >{{ $Reservation->paid_price }} $</td>
                    <td scope="row" >{{ $Reservation->accompany_number}}</td>
                    <td scope="row" >{{ $Reservation->room->number}}</td>    
                        @if (auth()->user()->role==='admin')       
                    <td scope="row" >{{ $Reservation->client->reception->name ?? ""}}</td>  
                      @endif            
            </tr>
                  @endforeach 
            </tbody>
        </table>
    </div>
</div>


@endsection