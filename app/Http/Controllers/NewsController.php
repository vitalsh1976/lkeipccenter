<?php

namespace App\Http\Controllers;

// use App\Mail\NewsShipped;
use App\Mail\NewsPublish;
use App\Mail\NewsError;
use App\Mail\NewsPublished;
use App\Mail\NewsCreated;
use App\Mail\NewsChange;
use App\Mail\NewsChanged;
use App\Models\News;
use App\Models\NewsFile;
use App\Models\NewsStatus;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\NewsLog;

class NewsController extends Controller
{
    //все новости
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole(['newschecker', 'superadmin'])) {
            $news = News::all()->reverse();
        } else {
            $news = News::where('user_id', $user->id)->orderBy('id', 'desc')->get();
        }

        return view('news.index', [
            'news' => $news
        ]);
    }


    //форма создания новости
    public function create()
    {
        return view('news.create', []);
    }


    //создание новости
    public function storeNews(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'text' => 'required|max:9000',
            'comments' => 'required',
            'nr-image' => 'required',
            'sites' => 'array|required'
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $news = new News();
        $news->user_id = Auth::id();
        $news->title = $request->title;
        $news->text = $request->text;
        $news->comments = $request->comments;
        $news->news_status_id = 3;
        foreach ($request->sites as $site) {
            if ($site == 'cepp') {
                $news->cepp = 1;
            }
            if ($site == 'buro') {
                $news->buro = 1;
            }
        }

        $news->save();
        $text = "Пользователь " . $news->user->name . " создал(а) заявку на новость с комментарием " . $news->comments; //текст для логов
        $this->createLog($news->user_id, $news->id, $text);
        if (count($request->files) > 0) {
            if ($request->file('nr-image')) {
                foreach ($request->file('nr-image') as $image) {
                    $upload_folder = 'public/news/' . $news->id;
                    $imageName = $image->getClientOriginalName();
                    $path = 'news/' . $news->id . '/' . $imageName;
                    $pathS = $image->storeAs($upload_folder, $imageName);
                    $fileModel = new NewsFile([
                        'path' => $path,
                        'name' => $imageName,
                        'type' => 1
                    ]);
                    $news->files()->save($fileModel);
                }
            }
            if ($request->file('nr-file')) {
                foreach ($request->file('nr-file') as $file) {
                    $upload_folder = 'public/news/' . $news->id;
                    $fileName = $file->getClientOriginalName();
                    $path = 'news/' . $news->id . '/' . $fileName;
                    $pathS = $file->storeAs($upload_folder, $fileName);
                    $fileModel = new NewsFile([
                        'path' => $path,
                        'name' => $fileName,
                        'type' => 2
                    ]);
                    $news->files()->save($fileModel);
                }
            }
        }
        Mail::to('v.shupenya@gigadesk.ru')->send(new NewsCreated($news));
        return redirect()->route('news-list')->with('success', 'Заявка на новость успешно создана.');
    }

    public function editNewsStatus($id)
    {
        return view('news.edit-news-status', [
            'itemNews' => News::find($id),
            'statuses' => NewsStatus::all()
        ]);
    }
    public function updateNewsStatus(Request $request, $id)
    {
        if ($request->status == 4 || $request->status == 5 || $request->status == 6) {
            $validator = Validator::make($request->all(), [
                'checker_comment' => 'required',
            ]);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
        }


        $news = News::find($id);
        $user = Auth::user();
        if (!$user->hasRole('superadmin') && $request->status == 5) {
            return redirect()->back()->with('error', 'У вас недостаточно прав.');
        }
        if (!$user->hasRole('newschecker') && $request->status == 6) {
            return redirect()->back()->with('error', 'У вас недостаточно прав.');
        }
        
        $status = $news->news_status_id;
        $news->news_status_id = $request->status ? $request->status : $status;
        $news->checker_comment = $request->checker_comment;
        $news->ckecker_id = Auth::id();

        $news->save();
        $updatedNews = News::find($id);
        $text = "Пользователь " . $updatedNews->checker->name . " изменил(а) статус заявки на новость на " . $updatedNews->status->name . " с комментарием " . $updatedNews->checker_comment; //текст для логов
        
        $this->createLog($user->id, $updatedNews->id, $text);
        if ($status == $updatedNews->news_status_id) {
            return redirect()->route('news-list')->with('error', 'Вы не поменяли статус новости.');
        }
        if ($updatedNews->news_status_id == 2) {
            Mail::to('v.shupenya@gigadesk.ru')->send(new NewsPublish($updatedNews)); //надо размещать новость
        }
        if ($updatedNews->news_status_id == 4) {
            Mail::to($updatedNews->user)->send(new NewsChange($updatedNews)); //надо изменить новость
        }
        if ($updatedNews->news_status_id == 5) {
            Mail::to('v.shupenya@gigadesk.ru')->send(new NewsPublished($updatedNews)); //новость размещена
        }
        if ($updatedNews->news_status_id == 6) {
            Mail::to('v.shupenya@gigadesk.ru')->send(new NewsError($updatedNews)); //новость размещена
        }
        
        return redirect()->route('news-list')->with('success', 'Статус новости изменен.');
    }

    //просмотр новости
    public function edit($id)
    {
        return view('news.edit', [
            'itemNews' => News::find($id),
            'statuses' => NewsStatus::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        
        if (isset($request->text_change)) {
            $news = News::find($id);
            $user = Auth::user();
            if ($user->id == $news->user_id) {
                $news->news_status_id = 3;
            } else {
                // $news->news_status_id = $request->status;
                $news->news_status_id = 2;
            }

            $news->title = $request->title;
            $news->text = $request->text;
            $news->comments = $request->comments;
            $news->cepp = 0;
            $news->buro = 0;
            foreach ($request->sites as $site) {
                if ($site == 'cepp') {
                    $news->cepp = 1;
                }
                if ($site == 'buro') {
                    $news->buro = 1;
                }
            }
            $news->save();
            if (count($request->files) > 0) {
                if ($request->file('nr-image')) {
                    foreach ($request->file('nr-image') as $image) {
                        $upload_folder = 'public/news/' . $news->id;
                        $imageName = $image->getClientOriginalName();
                        $path = 'news/' . $news->id . '/' . $imageName;
                        $pathS = $image->storeAs($upload_folder, $imageName);
                        $fileModel = new NewsFile([
                            'path' => $path,
                            'name' => $imageName,
                            'type' => 1
                        ]);
                        $news->files()->save($fileModel);
                    }
                }
                if ($request->file('nr-file')) {
                    foreach ($request->file('nr-file') as $file) {
                        $upload_folder = 'public/news/' . $news->id;
                        $fileName = $file->getClientOriginalName();
                        $path = 'news/' . $news->id . '/' . $fileName;
                        $pathS = $file->storeAs($upload_folder, $fileName);
                        $fileModel = new NewsFile([
                            'path' => $path,
                            'name' => $fileName,
                            'type' => 2
                        ]);
                        $news->files()->save($fileModel);
                    }
                }
            }
            $updatedNews = News::find($id);
            $text = "Пользователь " . $updatedNews->user->name . " изменил(а) заявку на новость. Новый статус " . $updatedNews->status->name . " с комментарием " . $updatedNews->comments; //текст для логов
            $this->createLog($user->id, $updatedNews->id, $text);
            if($updatedNews->news_status_id == 3){
                Mail::to('v.shupenya@gigadesk.ru')->send(new NewsChanged($updatedNews)); //новость обновлена (исправлены неточности)
            }
            if($updatedNews->news_status_id == 2){
                Mail::to('v.shupenya@gigadesk.ru')->send(new NewsPublish($updatedNews)); //надо размещать новость
            }
            return redirect()->route('news-list')->with('success', 'Новость изменена.');
        } elseif (isset($request->status_change)) {
            return $this->updateNewsStatus($request, $id);
        }


        // }
        // if ($news->news_status_id != 1) {
        //     if ($user->hasRole(['newschecker', 'superadmin'])) {
        //         if ($user->id == $news->ckecker_id || $user->hasRole(['superadmin'])) {
        //             if (is_null($request->checker_comment) && $request->status == 4) {
        //                 return redirect()->back()->with('error', 'При отклонении комментарий обязателен.');
        //             }
        //             if ($news->news_status_id != $request->status) {
        //                 $news->news_status_id = $request->status;
        //                 $news->checker_comment = $request->checker_comment;
        //                 $news->ckecker_id = Auth::id();
        //                 $news->save();
        //                 $updatedNews = News::find($id);
        //                 $text = "Пользователь " . $updatedNews->checker->name . " изменил(а) статус заявки на новость на " . $updatedNews->status->name . " с комментарием " . $updatedNews->checker_comment; //текст для логов
        //                 $this->createLog($user->id, $updatedNews->id, $text);
        //                 if ($request->status == 2) {
        //                     Mail::to('v.shupenya@gigadesk.ru')->send(new NewsShipped($news));
        //                     return redirect()->route('news-list')->with('success', 'Статус новости изменен. Данные отправлены для размещения на сайт.');
        //                 }
        //                 return redirect()->route('news-list')->with('success', 'Статус новости изменен.');
        //             } else {
        //                 return redirect()->route('news-list')->with('success', 'Ну Вы ничего и не поменяли');
        //             }
        //         } else {
        //             return redirect()->route('news-list')->with('error', 'у вас недостаточно полномочий.');
        //         }
        //     } else {
        //         return redirect()->route('news-list')->with('error', 'у вас нет прав.');
        //     }
        // } else {
        //     if ($user->hasRole(['newschecker', 'superadmin'])) {
        //         if (is_null($request->checker_comment) && $request->status == 4) {
        //             return redirect()->back()->with('error', 'При отклонении комментарий обязателен.');
        //         }
        //         if ($news->news_status_id != $request->status) {
        //             $news->news_status_id = $request->status;
        //             $news->checker_comment = $request->checker_comment;
        //             $news->ckecker_id = Auth::id();
        //             $news->save();
        //             $updatedNews = News::find($id);
        //             $text = "Пользователь " . $updatedNews->checker->name . " изменил(а) статус заявки на новость на " . $updatedNews->status->name . " с комментарием " . $updatedNews->checker_comment; //текст для логов
        //             $this->createLog($user->id, $updatedNews->id, $text);
        //             if ($request->status == 2) {
        //                 Mail::to('v.shupenya@gigadesk.ru')->send(new NewsShipped($news));
        //                 return redirect()->route('news-list')->with('success', 'Статус новости изменен. Данные отправлены для размещения на сайт.');
        //             }
        //             return redirect()->route('news-list')->with('success', 'Статус новости изменен.');
        //         } else {
        //             return redirect()->route('news-list')->with('success', 'Ну Вы ничего и не поменяли');
        //         }
        //     } else {
        //         return redirect()->route('news-list')->with('error', 'у вас нет прав.');
        //     }
        // }

        // if ($news->news_status_id != $request->status) {
        //     $news->news_status_id = $request->status;
        //     $news->checker_comment = $request->checker_comment;
        //     $news->ckecker_id = Auth::id();
        //     $news->save();
        //     if ($request->status == 2) {
        //         Mail::to('v.shupenya@gigadesk.ru')->send(new NewsShipped($news));
        //         return redirect()->route('news-list')->with('success', 'Статус новости изменен. Данные отправлены для размещения на сайт.');
        //     }
        //     return redirect()->route('news-list')->with('success', 'Статус новости изменен.');
        // } else {
        //     return redirect()->route('news-list')->with('success', 'Ну Вы ничего и не поменяли');
        // }
    }
    private function createLog($user_id, $news_id, $text)
    {
        NewsLog::create([
            'news_id' => $news_id,
            'user_id' => $user_id,
            'text' => $text
        ]);
    }
    public function deleteNewsImage($id)
    {
        $image = NewsFile::find($id);
        Storage::delete('public/' . $image->path);
        $image->delete();
        return ['answer' => 'deleted'];
    }
}
