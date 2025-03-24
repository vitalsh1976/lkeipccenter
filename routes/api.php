<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\NewsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\PhoneBook;
use App\Models\Town;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::get('/phone-book/{slug}/{query}', [PhoneBookController::class, 'search']);
Route::get('/phone-book/{slug}/{query}', function ($slug, $querys) {
    $town = Town::where('slug', $slug)->first();
    $townId = $town->id;
    if ($querys == 'getallcontacts') {
        $result = PhoneBook::where('town_id', $townId)->get();
    } else {
        // $result = PhoneBook::where('town_id', $townId)
        //     ->where(function ($query) use ($querys) {
        //         $query->where('full_name', 'like', '%' . $querys . '%')
        //             ->orWhere('dob_number', 'like', '%' . $querys . '%')->orWhere('job_title', 'like', '%' . $querys . '%');
        //     })->get();
        $result = PhoneBook::where('town_id', $townId)->whereHas('department', function ($query) use ($querys) {
            $query->where('name', 'like', '%' . $querys . '%');
        })->orWhere(function ($query) use ($querys) {
            $query->where('full_name', 'like', '%' . $querys . '%')
                ->orWhere('dob_number', 'like', '%' . $querys . '%')->orWhere('job_title', 'like', '%' . $querys . '%');
        })
            ->get();
    }

    return $result;
});
Route::get('/pdf-files/{query}', [Controller::class, 'pdfSearch']);

Route::post('/delete-news-image/{id}', [NewsController::class, 'deleteNewsImage']);
