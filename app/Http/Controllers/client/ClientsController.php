<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Countries\Package\Countries;
use Stripe\Checkout\Session;
use Stripe\Stripe;

// 
class ClientsController extends Controller
{
    public function index()
    {
        $rooms = Room::doesntHave('reservation')->with('floor')->get();
        return view('clients.index', compact('rooms'));
    }
    public function my_reservations()
    {
        if (Auth::user()->role === 'admin') {
            $Reservations = Reservation::all();
        } else {
            $Reservations = Reservation::where('client_id', Auth::id())->get();
        }
        return view('clients.my-reservations', compact('Reservations'));
    }
    public function show(Room $room)
    {
        return view('clients.show', compact('room'));
    }
    public function store(Request $request, Room $room)
    {
        $data = $request->validate([
            'accompany_number' => ['integer', 'required', 'min:0', 'max:' . $room->capacity]
        ]);
        $data['client_id'] = Auth::id();
        $data['room_id'] = $room->id;
        $data['paid_price'] = $room->price;

        Stripe::setApiKey(config('services.stripe.secret'));

        $checkoutSession = Session::create([
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Room #' . $room->number,
                    ],
                    'unit_amount' => $room->price * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('client.reservations.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('client.index'),
        ]);
        session(['pending_reservation' => $data]);
        return redirect($checkoutSession->url);
    }
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        $reservationData = session('pending_reservation');

        if (!$sessionId || !$reservationData) {
            return redirect()->route('client.index');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::retrieve($sessionId);

        if ($session->payment_status === 'paid') {
            Reservation::create($reservationData);
            session()->forget('pending_reservation');

            return redirect()->route('client.my-reservations');
        }

        return redirect()->route('client.index');
    }
}
