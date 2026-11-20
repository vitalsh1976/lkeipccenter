<?php

namespace App\Http\Controllers;

use App\Mail\EventCreated;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $events = Event::with('creator')->orderByDesc('id')->paginate(5);
        $events = Event::with('creator')->orderByDesc('id')->get();
        return view('events/index', [
            'events' => $events
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('events/create', []);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'begin_date' => 'required|date_format:Y-m-d',
            'event_end_date' => 'required|date_format:Y-m-d',
            'event_name' => 'required|string',
            'event_place' => 'required|string',
            'organizer' => 'string|nullable',
            'conditions' => 'string|nullable',
            'cepp_participants' => 'required|string',
            'resolution' => 'string|nullable',
            'media' => 'string|nullable',
            'news-link' => 'string|nullable',
        ]);
        $user_id = Auth::id();
        $event = new Event();
        $event->begin_date = $request->begin_date;
        $event->event_end_date = $request->event_end_date;
        $event->event_name = $request->event_name;
        $event->event_place = $request->event_place;
        $event->organizer = $request->organizer;
        $event->conditions = $request->conditions;
        $event->cepp_participants = $request->cepp_participants;
        $event->resolution = $request->resolution;
        $event->media = $request->media;
        $event->news_link = $request->news_link;
        $event->begin_date = $request->begin_date;
        $event->user_id = $user_id;
        $event->save();
        $emails = User::role(['eventchanger'])
                     ->pluck('email')->toArray();
        // Mail::to(['m.volosatova@eipc.center', 'a.gorkov@eipc.center'])->send(new PublicationCreated($publication));
        Mail::to($emails)->send(new EventCreated());
        return redirect()->route('events.index')->with('success', 'Мероприятие успешно создано.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $event = Event::find($id);
        return view('events/edit', [
            'event' => $event
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'begin_date' => 'required|date_format:Y-m-d',
            'event_end_date' => 'required|date_format:Y-m-d',
            'event_name' => 'required|string',
            'event_place' => 'required|string',
            'organizer' => 'string|nullable',
            'conditions' => 'string|nullable',
            'cepp_participants' => 'required|string',
            'resolution' => 'string|nullable',
            'media' => 'string|nullable',
            'news-link' => 'string|nullable',
        ]);
        $event = Event::find($id);
        $event->begin_date = $request->begin_date;
        $event->event_end_date = $request->event_end_date;
        $event->event_name = $request->event_name;
        $event->event_place = $request->event_place;
        $event->organizer = $request->organizer;
        $event->conditions = $request->conditions;
        $event->cepp_participants = $request->cepp_participants;
        $event->resolution = $request->resolution;
        $event->media = $request->media;
        $event->news_link = $request->news_link;
        $event->begin_date = $request->begin_date;
        $event->save();
        return redirect()->route('events.index')->with('success', 'Мероприятие успешно изменено.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
