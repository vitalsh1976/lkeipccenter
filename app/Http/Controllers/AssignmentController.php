<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentComment;
use App\Models\AssignmentStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\CreateAssignment;
use App\Mail\ChangeAssignmentStatus;
use App\Models\AssignmentLog;
use App\Events\NewAssignment;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pass = Auth::user()->password;
        $messagePass = "";
        if (Hash::check('00000000', $pass)) {
            $messagePass = "Смените пароль";
        }
        $assignments = Assignment::orderBy('id', 'desc')->where('complete', false)->get();
        // dd($assignments);
        return view('assignment.index', [
            'messagePass' => $messagePass,
            'assignments' => $assignments
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $statuses = AssignmentStatus::all();
        $users = User::all();
        return view('assignment.create', [
            'users' => $users,
            'statuses' => $statuses
        ]);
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
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d',
            'assignment_text' => 'required',
            'executor_id' => 'required|array',
            'comments' => 'max:2000'
        ]);
        DB::beginTransaction();
        try {
            $assignment = Assignment::create([
                'creator_id' => Auth::id(),
                'start_date' => $request->start_date,
                'assignment_text' => $request->assignment_text,
                // 'executor_id' => $request->executor_id,
                'end_date' => $request->end_date,
                'assignment_status_id' => $request->assignment_status_id
            ]);
            foreach($request->executor_id as $eId){
                $assignment->user()->attach($eId);
            }
            
            if ($assignment) {
                if (!is_null($request->comments)) {
                    $comment = AssignmentComment::create([
                        'assignment_id' => $assignment->id,
                        'user_id' => Auth::id(),
                        'text' => $request->comments
                    ]);
                    if ($comment) {
                        DB::commit();
                    }
                } else {
                    DB::commit();
                }
                $this->createAssignmentLog($assignment->id, Auth::user()->name, "создал(а)", $request->comments, $request->assignment_status_id);
                foreach($assignment->user as $u){
                    Mail::to($u->email)->send(new CreateAssignment($assignment));
                    NewAssignment::dispatch($u->id);//уведомления, если что раскомментить
                }
                // Log::info('Создано поручение: '.$assignment->assignment_text);//логи, если что раскомментить
                return redirect()->route('home')->with('success', 'Поручение успешно создано');
            }
        } catch (\Exception $ex) {
            DB::rollback();
            return response()->json(['error' => $ex->getMessage()], 500);
        }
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
        $assignment = Assignment::find($id);
        $users = User::all();
        $statuses = AssignmentStatus::all();
        return view('assignment.edit', [
            'users' => $users,
            'assignment' => $assignment,
            'statuses' => $statuses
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
        $user = Auth::user();
        $assignment = Assignment::find($id);
        if ($user->hasRole('secretariat')) {
            $request->validate([
                'start_date' => 'required|date_format:Y-m-d',
                'end_date' => 'required|date_format:Y-m-d',
                'assignment_text' => 'required',
                'executor_id' => 'required|array',
                'comments' => 'max:2000',
                'assignment_status_id' => '',
            ]);
            DB::beginTransaction();
            try {
                $assignment->start_date = $request->start_date;
                $assignment->end_date = $request->end_date;
                $assignment->assignment_text = $request->assignment_text;
                $assignment->assignment_status_id = $request->assignment_status_id;
                $assignment->user()->sync($request->executor_id);
                if (!is_null($request->comments)) {
                    $assignment->save();
                    // $assignment->user()->sync($request->executor_id);
                    $assignment->comments()->create([
                        'assignment_id' => $assignment->id,
                        'user_id' => Auth::id(),
                        'text' => $request->comments
                    ]);
                    // dd($assignment);
                    $this->createAssignmentLog($assignment->id, Auth::user()->name, "изменил(а)", $request->comments, $request->assignment_status_id);
                    DB::commit();
                    return redirect()->route('home')->with('success', 'Поручение успешно изменено.');
                } else {
                    if ($assignment->isClean()) {
                        // $assignment->user()->sync($request->executor_id);
                        DB::commit();
                        return redirect()->route('home')->with('success', 'Поручение успешно изменено.');
                    }
                    $assignment->save();
                    // $assignment->user()->sync($request->executor_id);
                    $this->createAssignmentLog($assignment->id, Auth::user()->name, "изменил(а)", $request->comments, $request->assignment_status_id);
                    DB::commit();
                    return redirect()->route('home')->with('success', 'Поручение успешно изменено');
                }
            } catch (\Exception $ex) {
                DB::rollback();
                return response()->json(['error' => $ex->getMessage()], 500);
            }
        } else {
            $request->validate([
                'assignment_status_id' => 'required',
                'comments' => 'max:2000'
            ]);
            if(!$assignment->complete){
                DB::beginTransaction();
                try {
                    $assignment->assignment_status_id = $request->assignment_status_id;
                    if ($request->assignment_status_id == "3" && is_null($request->comments)) {
                        // dd($request);
                        $request->session()->flash('old_assignment_status_id', $request->assignment_status_id);
                        return redirect()->route('assignment-edit', $id)->withErrors(['errors' => 'Если контроль поручения - "не исполнено", Обязательно заполните комментарий']);
                    }
                    if ($assignment->save()) {
                        if (!is_null($request->comments)) {
                            $comment = AssignmentComment::create([
                                'assignment_id' => $assignment->id,
                                'user_id' => Auth::id(),
                                'text' => $request->comments
                            ]);
                            if ($comment) {
                                $this->createAssignmentLog($assignment->id, Auth::user()->name, "изменил(а)", $request->comments, $request->assignment_status_id);
                                DB::commit();
                            }
                        } else {
                            $this->createAssignmentLog($assignment->id, Auth::user()->name, "изменил(а)", $request->comments, $request->assignment_status_id);
                            DB::commit();
                        }
                        Mail::to($assignment->creator->email)->send(new ChangeAssignmentStatus($assignment));
                        return redirect()->route('home')->with('success', 'Поручение успешно изменено');
                    }
                } catch (\Exception $ex) {
                    DB::rollback();
                    return response()->json(['error' => $ex->getMessage()], 500);
                }
            } else {
                return redirect()->route('home')->with('success', 'Поручение завершено!!!');
            }
            
        }
    }

    public function complete($id)
    {
        $user = Auth::user();
        if ($user->hasRole('secretariat')) {
            $assignment = Assignment::find($id);
            $assignment->complete = 1;
            $assignment->save();
            $this->createAssignmentLog($id, Auth::user()->name, "завершил(а)");
            return redirect()->route('home')->with('success', 'Задача завершена');
        }
    }

    public function createAssignmentLog($assignmentId, $name, $eventText, $comment = null, $statusId = null)
    {
        $assignment = Assignment::find($assignmentId);
        $text = "";
        $text .= "Пользователь " . $name . " " . $eventText . " поручение " . $assignment->assignment_text . ".";
        $text .= " Дата создания: " . $assignment->start_date . ".";
        $text .= " Срок исполнения: " . $assignment->end_date . ".";
        $text .= " Ответственный(е): ";
        foreach($assignment->user as $user){
            $text .= $user->name . ", ";
        }
        if (!is_null($comment)) {
            $text .= " С комментарием: " . $comment;
        } else {
            $text .= " Без комментария";
        }
        if(!is_null($statusId)){
            $text .= " Контроль исполнения - " . AssignmentStatus::find($statusId)->status_name;
        }
        AssignmentLog::create([
            'assignment_id' => $assignment->id,
            'user_id' => $assignment->creator->id,
            'text' => $text
        ]);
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
