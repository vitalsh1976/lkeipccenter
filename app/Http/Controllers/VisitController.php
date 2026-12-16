<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Models\Guest;
use App\Models\Reason;
use App\Models\Transport;
use App\Models\User;
use App\Models\Visit;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $currentUser = auth()->user();

        if ($currentUser->boss || $currentUser->deputy) {
            $visits = Visit::with(['user', 'creator', 'transport'])
                ->whereHas('creator', function ($query) use ($currentUser) {
                    $query->where('department_id', '=', $currentUser->department_id);
                })
                ->get();
        } else {
            $visits = Visit::with(['user', 'creator', 'transport', 'reasons'])
                ->whereHas('creator', function ($query) use ($currentUser) {
                    $query->where('id', '=', $currentUser->id);
                })
                ->get();
        }
        // dd($visits);
        // $visits = Visit::with(['user', 'creator', 'transport'])->get();
        return view('visits.index', [
            'visits' => $visits
        ]);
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
        // dd($request);
        $validated = $request->validated();
        $currentUser = auth()->user();
        // dd($validated);
        $visit = new Visit();
        $visit->creator_id = Auth::id();
        // $visit->visitor = $validated['visitor'];
        // $visit->organization = $validated['organization'];
        $visit->visit_date = $validated['visit_date'];
        $visit->start_time = $validated['start_time'];
        $visit->end_time = $validated['end_time'];
        $visit->target_user = $validated['target_user'];
        $visit->visit_purpose = $validated['visit_purpose'];
        $visit->status = $currentUser->boss || $currentUser->deputy ? 3 : 1;
        DB::beginTransaction();
        try {
            $visit->save();
            $guestIds = [];
            foreach ($validated['visitors'] as $visitor) {
                if (blank($visitor['name'] ?? null)) {
                    continue;
                }
                $guest = new Guest();
                $guest->name = $visitor['name'];
                $guest->email = $visitor['email'] ?? null;
                $guest->organization = $validated['organization'];
                $guest->phone = $validated['phone'];
                $guest->save();
                $guestIds[] = $guest->id;
            }
            $visit->guests()->sync($guestIds);
            $visit->save();


            if (isset($validated['is_transport'])) {
                $transport = new Transport();
                $transport->creator_id = Auth::id();
                $transport->car_number = $validated['car_number'];
                $transport->car_model = $validated['car_model'];
                $transport->date_in = $validated['visit_date'];
                $transport->time_in = $validated['start_time'];
                $transport->time_out = $validated['end_time'];
                $transport->status = $currentUser->boss || $currentUser->deputy ? 3 : 1;
                $transport->save();
                $visit->transport()->associate($transport);
                $visit->save();
            }
            DB::commit();
            return redirect()->route('visits.index')->with('success', "Заявка на посещение успешно создана.");
        } catch (Exception) {
            DB::rollBack();
            return redirect()->route('visits.index')->with('error', "Ошибка при создании заявки.");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Visit $visit)
    {
        $visit->load(['creator', 'user', 'transport']);
        return view('visits.show', [
            'visit' => $visit
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Visit $visit)
    {
        $visit->load('transport');
        $visit->load('guests');
        $users = User::all();
        return view('visits.edit', [
            'visit' => $visit,
            'users' => $users
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        $validated = $request->validated();
        // $visit->creator_id = Auth::id();
        // $visit->visitor = $validated['visitor'];
        // $visit->organization = $validated['organization'];
        $visit->visit_date = $validated['visit_date'];
        $visit->start_time = $validated['start_time'];
        $visit->end_time = $validated['end_time'];
        $visit->target_user = $validated['target_user'];
        $visit->visit_purpose = $validated['visit_purpose'];
        // $visit->transport_id = $validated['transport_id'];
        DB::beginTransaction();
        try {
            $visit->save();
            $guestIds = [];
            foreach ($validated['visitors'] as $visitor) {
                if (blank($visitor['name'] ?? null)) {
                    continue;
                }
                // $guest = new Guest();
                // $guest->name = $visitor['name'];
                // $guest->email = $validated['email'];
                // $guest->organization = $validated['organization'];
                // $guest->phone = $validated['phone'];
                // $guest->save();
                // $guestIds[] = $guest->id;
                $guest = Guest::updateOrCreate([
                    'name' => $visitor['name'],
                    'email' => $visitor['email'] ?? null,
                    'organization' => $validated['organization'],
                    'phone' => $validated['phone']
                ]);
                $guestIds[] = $guest->id;
            }
            $visit->guests()->sync($guestIds);

            $visit->save();
            Guest::doesntHave('visits')->delete();
            if (isset($validated['is_transport'])) {
                if ($visit->transport()->exists()) {
                    $visit->load('transport');
                    $visit->transport->car_number = $validated['car_number'];
                    $visit->transport->car_model = $validated['car_model'];
                    $visit->transport->save();
                } else {
                    $transport = new Transport();
                    $transport->creator_id = Auth::id();
                    $transport->car_number = $validated['car_number'];
                    $transport->car_model = $validated['car_model'];
                    $transport->save();
                    $visit->transport()->associate($transport);
                    $visit->save();
                }
            } else {
                $transport = $visit->transport;
                $visit->transport()->dissociate();
                $visit->save();
                $transport?->delete();
            }
            DB::commit();
            return redirect()->route('visits.index')->with('success', "Заявка на посещение успешно изменена.");
        } catch (Exception) {
            DB::rollBack();
            return redirect()->route('visits.index')->with('error', "Ошибка при изменении заявки.");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Visit $visit)
    {
        //
    }

    public function changeVisitStatus(Visit $visit, Request $request)
    {
        $validated = $request->validate([
            'solution' => ['required', 'integer', 'in:2,3'],
            'reason' => 'exclude_if:solution,3|required|string',
        ]);
        // dd($visit->transport);
        $currentUser = auth()->user();
        if ($currentUser->boss || $currentUser->deputy) {
            $visit->status = $request->solution;
            if($request->reason){
                $reason = new Reason();
                $reason->message = $request->reason;
                $reason->visit_id = $visit->id;
                $reason->save();
            }
            $visit->save();

            if ($visit->transport()->exists()) {
                $visit->load('transport');
                $visit->transport->status = $request->solution;
                $visit->transport->save();
            }

            return redirect()->route('visits.index')->with('success', "Статус заявки изменен.");
        } else {
            return redirect()->route('visits.index')->with('error', "Недостаточно прав.");
        }
    }
}
