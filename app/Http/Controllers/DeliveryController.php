<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Delivery;
use App\Models\Department;
use App\Mail\CreateDelivery;
use Illuminate\Support\Facades\Mail;

class DeliveryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole(['secretariat'])) {
            $deliveries = Delivery::orderBy('id', 'desc')->paginate(15);
        } else {
            $deliveries = Delivery::where('creator_id', $user->id)->orderBy('id', 'desc')->paginate(15);
        }
        
        return view('delivery.index', [
            'deliveries' => $deliveries
        ]);
    }

    /**
     * показывает форму создания
     */
    public function create()
    {
        $departments = Department::all();
        return view('delivery/create', [
            'departments' => $departments,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'request_date' => 'required|date',
            'request_time' => 'required',
            'purpose_of_the_trip' => 'required',
            'letter_number' => 'required',
            'creator_phone' => 'required',
            'recipient' => 'required',
            'delivery_address' => 'required',
            'contact_person' => 'required',
            'contact_person_phone' => 'required',
            'delivery_date' => 'required|date',
            'department_id' => 'required|integer'
        ]);
        $delivery = Delivery::create([
            'request_date' => $request->request_date,
            'request_time' => $request->request_time,
            'purpose_of_the_trip' => $request->purpose_of_the_trip,
            'letter_number' => $request->letter_number,
            'creator_id' => Auth::id(),
            'department_id' => $request->department_id,
            'creator_phone' => $request->creator_phone,
            'recipient' => $request->recipient,
            'delivery_address' => $request->delivery_address,
            'contact_person' => $request->contact_person,
            'contact_person_phone' => $request->contact_person_phone,
            'delivery_date' => $request->delivery_date,
            'delivery_type' => $request->delivery_type,
            'power_of_attorney' => $request->power_of_attorney,
            'delivery_status' => 'На рассмотрении',
        ]);
        Mail::to('v.shupenya@gigadesk.ru')->send(new CreateDelivery($delivery));
        return redirect()->route('delivery')->with('success', 'Заявка на доставку успешно создана');
    }

    public function edit($id)
    {
        $delivery = Delivery::find($id);
        return view('delivery/edit', [
            'delivery' => $delivery,
        ]);
    }

    public function update(Request $request, $id)
    {
        $delivery = Delivery::find($id);
        $delivery->delivery_status = $request->delivery_status;
        $delivery->save();
        return redirect()->route('delivery')->with('success', 'Статус заявки успешно изменен.');
    }
}
