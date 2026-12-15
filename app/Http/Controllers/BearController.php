<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Bear;
use App\Models\Town;
use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BearController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $kers = Bear::paginate(15);
        return view('ker/index', [
            'kers' => $kers,
        ]);
    }
    /**
     * показывает форму создания
     */
    public function create()
    {
        $departments = Department::all();
        return view('ker/create', [
            'departments' => $departments,
        ]);
    }
    /**
     * создает запись
     */
    public function store(Request $request)
    {
        // dd($request);
        $ker = Bear::create([
            'applicant' => $request->applicant,
            'onv_name' => $request->onv_name,
            'onv_code' => $request->onv_code,
            'application' => $request->application,
            'receipt_date' => $request->receipt_date,
            'inner_number' => $request->inner_number,
            'main_its' => $request->main_its,
            'submain_its' => $request->submain_its,
            'department_id' => $request->department,
            'application_type' => $request->application_type,
            'ep_type' => $request->ep_type,
            'ep_date' => $request->ep_date,
            'ep_kind' => $request->ep_kind,
            'ep_loading_date' => $request->ep_loading_date,
            'application_pretype' => $request->application_pretype,
            'description' => $request->description,
            'celebrity' => $request->celebrity,
            // 'user_id' => Auth::id(),
        ]);
        $request->file('ep_word_path')->storeAs(
            'public/kers/' . $ker->id,
            'docx_' . $ker->id . '.' . $request->file('ep_word_path')->getClientOriginalExtension(),
        );
        $docxPath = "/storage/kers/" . $ker->id . '/' . 'docx_' . $ker->id . '.' . $request->file('ep_word_path')->getClientOriginalExtension();
        $ker->ep_word_path = $docxPath;
        $request->file('ep_pdf_path')->storeAs(
            'public/kers/' . $ker->id,
            'pdf_' . $ker->id . '.' . $request->file('ep_pdf_path')->getClientOriginalExtension(),
        );
        $pdfPath = "/storage/kers/" . $ker->id . '/' . 'pdf_' . $ker->id . '.' . $request->file('ep_pdf_path')->getClientOriginalExtension();
        $ker->ep_pdf_path = $pdfPath;
        $ker->save();
        return redirect()->route('ker')->with('success', 'Заявка КЕР успешно создана');
    }
    /**
     * удаляет запись
     */
    public function destroy()
    {
    }
    /**
     * создает форму для редактирования
     */
    public function edit($id)
    {
        $ker = Bear::find($id);
        $departments = Department::all();
        return view('ker/update', [
            'ker' => $ker,
            'departments' => $departments
        ]);
    }
    /**
     * обновляет запись
     */
    public function update(Request $request, $id)
    {
        Bear::find($id)->update([
            'applicant' => $request->applicant,
            'onv_name' => $request->onv_name,
            'onv_code' => $request->onv_code,
            'application' => $request->application,
            'receipt_date' => $request->receipt_date,
            'inner_number' => $request->inner_number,
            'main_its' => $request->main_its,
            'submain_its' => $request->submain_its,
            'department_id' => $request->department,
            'application_type' => $request->application_type,
            'ep_type' => $request->ep_type,
            'ep_date' => $request->ep_date,
            'ep_kind' => $request->ep_kind,
            'ep_loading_date' => $request->ep_loading_date,
            'application_pretype' => $request->application_pretype,
            'description' => $request->description,
            'celebrity' => $request->celebrity,
        ]);
        return redirect()->route('ker')->with('success', 'Заявка КЕР успешно обновлена');
    }

}
