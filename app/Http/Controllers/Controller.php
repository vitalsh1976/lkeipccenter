<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // public function indexI(){
    //     $pass = Auth::user()->password;
    //     $messagePass = "";
    //     if (Hash::check('00000000', $pass)){
    //         $messagePass = "Смените пароль";
    //     }
    //     return view('assignment.index', [
    //         'messagePass' => $messagePass
    //     ]);
    // }
    public function showMaterialsPage(){
        $oneSFiles = Storage::files('public/videos/one_s');
        $occuSafetyFiles = Storage::files('public/videos/occupational_safety');
        $oneSVideos = [];
        $occuSafetyVideos = [];
        foreach($oneSFiles as $key => $file){
            $url = Storage::url($file);
            $arr = explode("/", $url);
            $oneSVideos[$key]["url"] = Storage::url($file);
            $oneSVideos[$key]["name"] = explode('.', $arr[array_key_last($arr)])[0];

        }
        foreach($occuSafetyFiles as $key => $file){
            $url = Storage::url($file);
            $arr = explode("/", $url);
            $occuSafetyVideos[$key]["url"] = Storage::url($file);
            $occuSafetyVideos[$key]["name"] = explode('.', $arr[array_key_last($arr)])[0];

        }
        return view('useful_materials.index', [
            'oneSVideos' => $oneSVideos,
            'occuSafetyVideos' => $occuSafetyVideos
        ]);
    }

    public function showCMKPage()
    {
        $files = Storage::files('public/smk');
        $videos = [];
        foreach($files as $key => $file){
            $url = Storage::url($file);
            $arr = explode("/", $file);
            $videos[$key]["url"] = Storage::url($file);
            $videos[$key]["name"] = $arr[array_key_last($arr)];
        }
        return view('cmk.index', [
            'videos' => $videos
        ]);
    }
    public function pdfSearch($query)
    {
        $files = Storage::files('public/smk');
        $search = [];
        if($query == 'getAllFiles'){
            foreach($files as $key => $file){
                $arr = explode("/", $file);
                $search[$key]["url"] = Storage::url($file);
                $search[$key]["name"] = $arr[array_key_last($arr)];
            }
        } else {
            foreach($files as $key => $file){
                $arr = explode("/", $file);
                $name = $arr[array_key_last($arr)];
                if(mb_stripos($name, $query) !== false){
                    $search[$key]["url"] = Storage::url($file);
                    $search[$key]["name"] = $arr[array_key_last($arr)];
                }
            }
        }
        return $search;
    }
}
