<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Models\Transport;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Support\Facades\Auth;

class VisitController extends Controller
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
        return view('visits.create', [
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVisitRequest $request)
    {
        $validated = $request->validated();
        $visit = new Visit();
        $visit->creator_id = Auth::id();
        $visit->visitor = $validated['visitor'];
        $visit->organization = $validated['organization'];
        $visit->visit_date = $validated['visit_date'];
        $visit->start_time = $validated['start_time'];
        $visit->end_time = $validated['end_time'];
        $visit->target_user = $validated['target_user'];
        $visit->visit_purpose = $validated['visit_purpose'];
        // $visit->transport_id = $validated['transport_id'];
        $visit->save();
        if(isset($validated['is_transport'])){
            $transport = new Transport();
            $transport->creator_id = Auth::id();
            $transport->car_number = $validated['car_number'];
            $transport->car_model = $validated['car_model'];
            $transport->save();
            $visit->transport()->associate($transport);
            $visit->save();
        }
        // $visit->save();

        // $visit->transport()



    }

    /**
     * Display the specified resource.
     */
    public function show(Visit $visit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Visit $visit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Visit $visit)
    {
        //
    }
}
