<?php

use App\Http\Controllers\ApplicationConferenceController;
use App\Http\Controllers\UsefulLinksController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EipcController;
use App\Http\Controllers\PhoneBookController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PublicationController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\BearController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\VisitController;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/testpage', function () {
        return view('welcome');
    });
    Route::get('/webmail', function () {
        return view('work_pages.webmail');
    })->name('webmail');
    Route::get('/cloud', function () {
        return view('work_pages.cloud');
    })->name('cloud');
    Route::get('/cepp-dgu', function () {
        return view('work_pages.dgu');
    })->name('cepp-dgu');
    Route::get('/eir-bp', function () {
        return view('work_pages.eir-bp');
    })->name('eir-bp');
    Route::get('/cepp-zup', function () {
        return view('work_pages.cepp-zup');
    })->name('cepp-zup');
    Route::get('/cepp-bp30', function () {
        return view('work_pages.cepp-bp30');
    })->name('cepp-bp30');


    Route::get('/ndt-discussion-users', function () {
        return view('discussion-users');
    });
    Route::get('/photos', function () {
        return view('photos.photos');
    })->name('photos');
    // Route::post('/logout', [Controller::class, 'logout'])->name('newlogout');
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // return redirect('https://auth.eipc.center/application/o/lk/end-session/');
        return true;
    })->name('newlogout');
    // Route::get('/', [Controller::class, 'indexI'])->name('home');
    Route::get('/', [AssignmentController::class, 'index'])->name('home');
    Route::get('/useful-materials', [Controller::class, 'showMaterialsPage'])->name('useful-materials');
    Route::get('/cmk', [Controller::class, 'showCMKPage'])->name('cmk');

    Route::get('/ker', [BearController::class, 'index'])->name('ker');
    Route::get('/ker/create', [BearController::class, 'create'])->name('create-ker');
    Route::post('/ker/store', [BearController::class, 'store'])->name('store-ker');
    Route::get('/ker/{id}/update', [BearController::class, 'edit'])->name('update-ker');
    Route::put('/ker/{id}/update', [BearController::class, 'update'])->name('change-ker');

    Route::get('/delivery', [DeliveryController::class, 'index'])->name('delivery');
    Route::get('/delivery/create', [DeliveryController::class, 'create'])->name('create-delivery');
    Route::post('/delivery/store', [DeliveryController::class, 'store'])->name('store-delivery');

    Route::group(['middleware' => ['role:secretariat']], function () {
        Route::get('/delivery/edit/{id}', [DeliveryController::class, 'edit'])->name('edit-delivery');
        Route::put('/delivery/update/{id}', [DeliveryController::class, 'update'])->name('update-delivery');
    });


    Route::get('/ppee', function () {
        return view('ppee/index');
    })->name('ppee');
    Route::get('/expert-community', function () {
        return view('expert-community/index');
    })->name('expert-community');

    Route::get('/logout', [LoginController::class, 'logout']);

    Route::delete('/phone-book/{id}', [PhoneBookController::class, 'destroy'])->name('phone-book.destroy');
    Route::get('/phone-book/{id}/edit', [PhoneBookController::class, 'edit'])->name('phone-book.edit');
    Route::put('/phone-book/{id}/update', [PhoneBookController::class, 'update'])->name('phone-book.update');
    Route::get('/phone-book/create', [PhoneBookController::class, 'create'])->name('phone-book.create');
    Route::post('/phone-book', [PhoneBookController::class, 'store'])->name('phone-book.store');

    Route::get('/create-news', [NewsController::class, 'create'])->name('create-news');
    Route::post('/create-news', [NewsController::class, 'storeNews'])->name('create-one-news');
    Route::get('/news-list', [NewsController::class, 'index'])->name('news-list');

    Route::group(['middleware' => ['role:newschecker|superadmin']], function () {
        Route::get('/edit-news-status/{id}', [NewsController::class, 'editNewsStatus'])->name("edit-news-status");
        Route::put('/edit-news-status/{id}', [NewsController::class, 'updateNewsStatus'])->name("update-news-status");
    });

    Route::get('/edit-news/{id}', [NewsController::class, 'edit'])->name('news-item');
    Route::put('/edit-news/{id}', [NewsController::class, 'update'])->name('news-item-update');

    Route::get('/phone-book/{slug}', [PhoneBookController::class, 'index'])->name('phone-book');
    Route::prefix('admin')->group(function () {
        Route::group(['middleware' => ['role:superadmin']], function () {
            Route::resource('users', UserController::class)->except([
                'show'
            ]);
        });
    });
    Route::group(['middleware' => ['role:secretariat']], function () {
        Route::get('/assignment/create', [AssignmentController::class, 'create'])->name('assignment-create');
        Route::post('/create-assignment', [AssignmentController::class, 'store'])->name('assignment-store');
    });
    Route::get('/assignment/edit/{id}', [AssignmentController::class, 'edit'])->name('assignment-edit');
    Route::put('/assignment/update/{id}', [AssignmentController::class, 'update'])->name('assignment-update');
    Route::put('/assignment/complete/{id}', [AssignmentController::class, 'complete'])->name('assignment-complete');

    Route::get('artisans', function () { //консольный роут
        Artisan::call('route:clear');
    });
    Route::resource('useful-links', UsefulLinksController::class);

    Route::group(['middleware' => ['role:watchdeletedpublications|superadmin']], function () {
        Route::get('publications/softdeleted', [PublicationController::class, 'getSoftDeleted']);
    });

    Route::resource('publications', PublicationController::class);
    Route::resource('events', EventController::class)->only([
        'index', 'create', 'store'
    ]);
    Route::group(['middleware' => ['role:eventchanger']], function () {
        Route::resource('events', EventController::class)->only([
            'update', 'edit', 'destroy'
        ]);
    });
    Route::put('/visits/{visit}/change-status', [VisitController::class, 'changeVisitStatus'])->name('change-visit-status');
    Route::resource('visits', VisitController::class)->only(['create', 'store', 'index', 'show']);

    // тут только пользователь, который создал заявку
    Route::resource('visits', VisitController::class)->only(['edit', 'update']);
    Route::resource('transports', TransportController::class)->only(['create', 'store', 'index']);

    // тут только пользователь, который создал заявку
    Route::resource('transports', TransportController::class)->only(['edit', 'update']);

    Route::get('department-users', [UserController::class, 'showDepartmentUsers'])->name('showDepartmentUsers');
    Route::patch('change-deputy/{department}/{user_id}', [DepartmentController::class, 'changeDeputy'])->name('change-deputy');
});

// Route::get('/auth/redirect', function () {
//     return Socialite::driver('eipc')->redirect();
// })->name('oauth');

// Route::get('/auth/callback', function () {
//     $user = Socialite::driver('eipc')->user();
//     dd($user);

//     // $user->token
// });
Route::get('/auth/redirect', [EipcController::class, 'redirectToProvider'])->name('auth-redirect');
Route::get('/auth/callback', [EipcController::class, 'handleProviderCallback'])->name('auth-callback');

Route::get('/artisans', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('storage:link');

    return "Cache is clear.";
});

Route::get('/auth/errors', function () {
    return view('oauth.index');
})->name('auth-errors');

Route::get('/create-conf-req', [ApplicationConferenceController::class, 'create'])->name("create-conf-req-form");
Route::post('/create-conf-req', [ApplicationConferenceController::class, 'store'])->name("create-conf-req");

Route::group(['middleware' => ['role:superadmin']], function () {
    Route::get('/conf-reqs', [ApplicationConferenceController::class, 'index'])->name("conf-reqs");
});
