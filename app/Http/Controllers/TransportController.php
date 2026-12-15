<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransportRequest;
use App\Http\Requests\UpdateTransportRequest;
use App\Models\Transport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TransportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('transport.create', [
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransportRequest $request)
    {
        $validated = $request->validated();
        $transport = new Transport();
        $transport->creator_id = Auth::id();
        $transport->car_number = $validated['car_number'];
        $transport->car_model = $validated['car_model'] ?? null;
        $transport->owner_id = $validated['owner_id'] ?? null;
        $transport->access_mode = $validated['access_mode'];
        $transport->date_in = $validated['date_in'] ?? null;
        $transport->time_in = $validated['time_in'] ?? null;
        $transport->time_out = $validated['time_out'] ?? null;
        $transport->long = $validated['long'] ?? null;
        $transport->organization = $validated['organization'] ?? null;
        $transport->type_of_cargo = $validated['type_of_cargo'] ?? null;
        $transport->load_zone = $validated['load_zone'] ?? null;
        $transport->target_user = $validated['target_user'] ?? null;
        $transport->responsible_employee = $validated['responsible_employee'] ?? null;
        $transport->save();
        return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show(Transport $transport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transport $transport)
    {
        $users = User::all();
        return view('transport.edit', [
            'users' => $users,
            'transport' => $transport
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransportRequest $request, Transport $transport)
    {
        return true;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transport $transport)
    {
        //
    }
}
