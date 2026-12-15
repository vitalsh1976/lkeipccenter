<?php

namespace App\Http\Controllers;

use App\Mail\CreatePublication;
use Illuminate\Http\Request;
use App\Models\ApplicationPublication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ApplicationPublicationController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        return view('appl-publ.create', [
            'user' => $user
        ]);
    }

    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'publ_status' => 'required',
            'publ_type' => 'required',
            'authors' => 'required',
            'publ_name' => 'required',
            'edition_name' => 'required',
            'publ_image' => 'required|image',
            'publ_file' => 'required|mimes:pdf',
        ]);
        if ($request->file('publ_image') && $request->file('publ_file')){
            $image_path = $request->file('publ_image')->store('publications');
            $file_path = $request->file('publ_file')->store('publications');
            $appPubl = new ApplicationPublication();
            $appPubl->user_id = Auth::id();
            $appPubl->status = $request->publ_status;
            $appPubl->name = $request->publ_name;
            $appPubl->type = $request->publ_type;
            $appPubl->authors = $request->authors;
            $appPubl->chapter = $request->chapter;
            $appPubl->edition_name = $request->edition_name;
            $appPubl->annotation = is_null($request->annotation) ? "" : $request->annotation;
            $appPubl->keywords = is_null($request->keywords) ? "" : $request->keywords;
            $appPubl->image_path = $image_path;
            $appPubl->file_path = $file_path;
            $appPubl->save();
            Mail::to('v.shupenya@gigadesk.ru')->send(new CreatePublication($appPubl));
            return redirect()->route('home')->with('success', 'Заявка на публикацию создана.');
        }
    }
}
