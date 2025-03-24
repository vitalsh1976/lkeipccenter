<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\PhoneBook;
use App\Models\Town;
use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhoneBookController extends Controller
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
    public function index($slug)
    {
        
        $phones = PhoneBook::select('phone_books.*')->with('department')
        ->join('departments', 'phone_books.department_id', 'departments.id')
        ->whereHas('town', (function(Builder $query) use ($slug){
                $query->where('slug', $slug);
            }))
        ->orderBy('departments.num')->get();
        $towns = Town::all();
        $filial = Town::where('slug', $slug)->first();
        return view('phone-book/index', [
            'phones' => $phones,
            'towns' => $towns,
            'filial' => $filial
        ]);
    }
    /**
     * показывает форму создания
     */
    public function create()
    {
        $filials = Town::all();
        $departments = Department::all();
        return view('phone-book/create', [
            'filials' => $filials,
            'departments' => $departments
        ]);
    }
    /**
     * создает запись
     */
    public function store(PhoneBook $pBook, Request $request)
    {
        $request->validate([
            'jobtitle' => 'required|max:255|min:3',
            'dob_number' => 'required|max:4|min:4',
            'department' => 'required',
            'filial' => 'required'
        ]);

        $phoneBook = new PhoneBook();
        $phoneBook->job_title = $request->jobtitle;
        $phoneBook->full_name = $request->fio;
        $phoneBook->dob_number = $request->dob_number;
        $phoneBook->corp_mobile_number = $request->corp_mob_number;
        $phoneBook->num = $pBook->where('department_id', $request->department)->max('num') + 1;
        $phoneBook->department_id = $request->department;
        $phoneBook->town_id = $request->filial;
        $phoneBook->save();
        $town = Town::where('id', $request->filial)->first();
        return redirect()->route('phone-book', $town->slug)->with('success', 'Контакт успешно создан');
    }
    /**
     * удаляет запись
     */
    public function destroy(PhoneBook $phoneBook, $id)
    {
        $phoneBook->destroy($id);
        return redirect()->back()->with('success', 'Запись успешно удалена');
    }
    /**
     * создает форму для редактирования
     */
    public function edit($id)
    {
        $phoneBook = PhoneBook::find($id);
        $filials = Town::all();
        $departments = Department::all();
        return view('phone-book/edit', [
            'filials' => $filials,
            'departments' => $departments,
            'phoneBook' => $phoneBook
        ]);
    }
    /**
     * обновляет запись
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jobtitle' => 'required|max:255|min:3',
            'dob_number' => 'required|max:4|min:4',
            'department' => 'required',
            'filial' => 'required'
        ]);
        PhoneBook::find($id)->update([
            'job_title' => $request->jobtitle,
            'full_name' => $request->fio,
            'dob_number' => $request->dob_number,
            'corp_mobile_number' => $request->corp_mob_number,
            // 'num' => PhoneBook::where('department_id', $request->department)->max('num') + 1,
            'department_id' => $request->department,
            'town_id' => $request->filial,
        ]);
        $town = Town::where('id', $request->filial)->first();
        return redirect()->route('phone-book', $town->slug)->with('success', 'Контакт успешно изменен');
    }

    public function search($slug, $query)
    {
        $town_id = Town::where('slug', $slug)->get();
        dd($town_id);
        $result = PhoneBook::where('full_name', 'like', $query)->orWhere('dob_number', 'like', $query)->orWhere('job_title', 'like', $query)->get();
        dd($result);
        return $result;
    }
}
