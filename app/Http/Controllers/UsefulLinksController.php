<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsefulLinks;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class UsefulLinksController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $usefulLinks = UsefulLinks::where('user_id', Auth::id())->orderBy('id')->get();
        return view('useful_links.index', [
            'links' => $usefulLinks
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('useful_links.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'url' => 'required',
        ]);
        $UsefulLink = UsefulLinks::create([
            'name' => $request->name,
            'url' => $request->url,
            'user_id' => Auth::id()
        ]);
        return redirect()->route('useful-links.index')->with('success', 'Ссылка успешно создана');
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
        $link = UsefulLinks::find($id);
        return view('useful_links.edit', [
            'link' => $link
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
            'name' => 'required',
            'url' => 'required',
        ]);
        $link = UsefulLinks::find($id);
        $link->name = $request->name;
        $link->url = $request->url;
        $link->save();
        return redirect()->route('useful-links.index')->with('success', 'Ссыдка успешно изменена');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        UsefulLinks::destroy($id);
        return redirect()->route('useful-links.index')->with('success', 'Ссыдка успешно удалена');
    }
}
