<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderBy('date', 'desc')->get();;
        return view('announcement.index', [
            'announcements' => $announcements
        ]);
    }

    public function create()
    {
        return view('announcement.create', []);
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required|date_format:Y-m-d',
            'description' => 'required'
        ]);
        $announcement = new Announcement();
        $announcement->creator_id = Auth::id();
        $announcement->title = $request->title;
        $announcement->description = $request->description;
        $announcement->date = $request->date;
        $announcement->file_path = null;
        if ($request->file('announcement_file')) {
            $file = $request->file('announcement_file');
            $upload_folder = 'public/pdf';
            $fileName = $file->getClientOriginalName();
            $announcement->file_path = 'storage/pdf/' . $fileName;
            $file->storeAs($upload_folder, $fileName);
        }
        $announcement->save();
        return redirect()->route('announcements-list')->with('success', 'Объявление успешно создано.');
    }
    public function update($id)
    {
        $announcement = Announcement::find($id);
        return view('announcement.update', [
            'announcement' => $announcement
        ]);
    }
    public function change($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required|date_format:Y-m-d',
            'description' => 'required'
        ]);
        $file_path = null;
        if ($request->file('announcement_file')) {
            $file = $request->file('announcement_file');
            $upload_folder = 'public/pdf';
            $fileName = $file->getClientOriginalName();
            $file_path = 'storage/pdf/' . $fileName;
            $file->storeAs($upload_folder, $fileName);
        }

        Announcement::find($id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'file_path' => $file_path
        ]);
        return redirect()->route('announcements-list')->with('success', 'Объявление успешно обновлено.');
    }
    public function destroy($id)
    {
        $announcement = Announcement::find($id);
        $announcement->delete();
        return redirect()->route('announcements-list')->with('success', 'Объявление успешно удалено.');
    }
}
