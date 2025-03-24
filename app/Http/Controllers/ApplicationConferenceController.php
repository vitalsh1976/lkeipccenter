<?php

namespace App\Http\Controllers;

use App\Mail\ConfReqShipped;
use App\Models\ApplicationConference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ApplicationConferenceController extends Controller
{
    //
    public function create()
    {
        $user = Auth::user();
        return view('conf-req.create', [
            'user' => $user
        ]);
    }

    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'conf_name' => 'required',
            'conf_type' => 'required',
            'conf_mode' => 'required',
            'conf_date' => 'required|date_format:Y-m-d',
            'conf_time' => 'required',
            'conf_duration' => 'required',
            // 'user_id' => 'required',
            'agreement' => 'required'
        ]);
        $appConf = new ApplicationConference;
        $appConf->conf_name = $request->conf_name;
        $appConf->conf_type = $request->conf_type;
        $appConf->conf_mode = $request->conf_mode;
        $appConf->conf_date = $request->conf_date;
        $appConf->conf_time = $request->conf_time;
        $appConf->conf_duration = $request->conf_duration;
        $appConf->agreement = true;
        $appConf->user_id = Auth::id();
        if(!is_null($request->record)){
            $appConf->record = true;
        }
        if(!is_null($request->it_presence)){
            $appConf->it_presence = true;
        }
        if(!is_null($request->youtube_transl)){
            $appConf->youtube_transl = true;
        }
        $appConf->halls = '';
        if(!empty($request->halls)){
            foreach($request->halls as $hall){
                $appConf->halls .= $hall . "<br/>";
            }
        }
        $appConf->file_path = '';
        $appConf->save();
        $appConf->file_path = '';
        if ($request->file('conf_file')){
            $upload_folder = 'public/conf/' . $appConf->id;
            $fileName = $request->file('conf_file')->getClientOriginalName();
            $request->file('conf_file')->storeAs($upload_folder, $fileName);
            $path = 'conf/' . $appConf->id . '/' . $fileName;
            $appConf->file_path = $path;
            $appConf->save();
        }
        // Отправка email
        Mail::to('v.shupenya@gigadesk.ru')->send(new ConfReqShipped($appConf));
        return redirect()->route('home')->with('success', 'Заявка на конференцию создана.');
    }

    public function index()
    {
        $confs = ApplicationConference::orderByDesc('created_at')->paginate(15);
        // dd($confs);
        return view('conf-req.index', [
            'confs' => $confs,
        ]);
    }
}
