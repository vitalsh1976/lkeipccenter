<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\PublicationAuthors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Filter;
use App\Models\Serie;

class PublicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('publications.index', [
            "publications" => Publication::orderBy('created_at', 'desc')->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $series = Serie::all();
        return view('publications.create', [
            'series' => $series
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
        // dd($request->filters);
        $request->validate([
            'shortName' => 'required',
            'articleTitle' => 'required',
            'publicationTitle' => 'required',
            'annotation' => 'required',
            'publicationType' => 'required',
            'industry' => 'required',
            'accessType' => 'required',
            'publicationYear' => 'required|size:4',
            'authorList' => 'required|array',
            'authorList.*.name' => 'required|string',
        ]);





        $publication = Publication::create([
            'shortName' => $request->shortName,
            'articleTitle' => $request->articleTitle,
            'publicationTitle' => $request->publicationTitle,
            'annotation' => $request->annotation,
            'publicationType' => $request->publicationType,
            'industry' => $request->industry,
            'accessType' => $request->accessType,
            'publicationYear' => $request->publicationYear,
            'user_id' => Auth::id()
        ]);
        if (isset($request->filters)) {
            foreach ($request->filters as $eId) {
                $publication->filters()->attach($eId);
            }
        }
        if (isset($request->series)) {
            foreach ($request->series as $sId) {
                $publication->series()->attach($sId);
            }
        }

        $filters = [];
        foreach ($publication->filters as $filter) {
            array_push($filters, $filter->eipc_id);
            // dd($filter->eipc_id);
        }
        $series = [];
        foreach ($publication->series as $serie) {
            array_push($series, $serie->id);
            // dd($filter->eipc_id);
        }
        $request->file('pdf_file')->storeAs(
            'public/publ/' . $publication->id,
            $request->file('pdf_file')->getClientOriginalName(),
        );
        $request->file('photo')->storeAs(
            'public/publ/' . $publication->id,
            $request->file('photo')->getClientOriginalName(),
        );
        $base64PdfForSite = false;
        if ($request->accessType == "Внутренний") {
            $request->file('pdf_file_site')->storeAs(
                'public/publ/' . $publication->id . '/site',
                $request->file('pdf_file_site')->getClientOriginalName(),
            );
            $publication->pdf_path_site = "/storage/publ/" . $publication->id . '/site/' . $request->file('pdf_file_site')->getClientOriginalName();
            $base64PdfForSite = base64_encode(file_get_contents("storage/publ/" . $publication->id . '/site/' . $request->file('pdf_file_site')->getClientOriginalName()));
        }
        $publication->pdf_path = "/storage/publ/" . $publication->id . '/' . $request->file('pdf_file')->getClientOriginalName();
        $publication->image_path = "/storage/publ/" . $publication->id . '/' . $request->file('photo')->getClientOriginalName();
        $publication->save();
        $base64str = base64_encode(file_get_contents("storage/publ/" . $publication->id . '/' . $request->file('pdf_file')->getClientOriginalName()));
        $base64picture = base64_encode(file_get_contents("storage/publ/" . $publication->id . '/' . $request->file('photo')->getClientOriginalName()));
        // $base64str = base64_encode(file_get_contents("storage/publ/" . $publication->id . '/' . $request->file('pdf_file')->getClientOriginalName()));


        $type = '';
        if ($request->publicationType == 'Статья') {
            $type = "tblarticle";
        } elseif ($request->publicationType == 'Книга') {
            $type = "tblbooks";
        } else {
        }
        $authorsString = '';
        $eirAuthors = [];
        foreach ($request->authorList as $key => $value) {
            foreach ($value as $v) {
                $author = new PublicationAuthors([
                    'name' => $v,
                ]);
                $publication->authors()->save($author);
                $authorsString .= $v . " ";
                array_push($eirAuthors, (object) ['fio' => $v]);
            }
        }
        // die();
        $ch = curl_init('https://eipc/scripts/create_material_from_lk.php');
        $siteFile = null;
        if ($request->accessType == "Внутренний") {
            $siteFile = new \CURLFile($_FILES['pdf_file_site']['tmp_name'], $_FILES['pdf_file_site']['type'], $_FILES['pdf_file_site']['name']);
        } else {
            $siteFile = new \CURLFile($_FILES['pdf_file']['tmp_name'], $_FILES['pdf_file']['type'], $_FILES['pdf_file']['name']);
        }
        $data = [
            'lk_id' => $publication->id,
            'shortName' => $request->shortName,
            'articleTitle' => $request->articleTitle,
            'publicationTitle' => $request->publicationTitle,
            'annotation' => $request->annotation,
            // 'type' => $type,
            'publicationType' => $request->publicationType,
            'industry' => $request->industry,
            'accessType' => $request->accessType,
            'publicationYear' => $request->publicationYear,
            'authors' => $authorsString,
            'filters' => json_encode($filters),
            'series' => json_encode($series),
            'photo' => new \CURLFile($_FILES['photo']['tmp_name'], $_FILES['photo']['type'], $_FILES['photo']['name']),
            'pdf_file' => $siteFile,
        ];
        // dd($data);
        curl_setopt($ch, CURLOPT_POST, 1);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST, '', '&'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        // $html = curl_exec($ch);
        // curl_close($ch);
        // dd(curl_error($ch));

        // $eirData = (object) [
        //     'extendOrderId' => (string) $publication->id,
        //     'shortName' => $request->shortName,
        //     'articleTitle' => $request->articleTitle,
        //     'publicationTitle' => $request->publicationTitle,
        //     'annotation' => $request->annotation,
        //     'biblRecord' => $request->biblRecord,
        //     'publicationType' => $request->publicationType,
        //     'industry' => $request->industry,
        //     'accessType' => $request->accessType,
        //     'publicationYear' => $request->publicationYear,
        //     'userName' => Auth::user()->name,
        //     "authorList" => $eirAuthors,
        //     "workFile" => [
        //         (object) [
        //             'filename' => $_FILES['pdf_file']['name'],
        //             'data' => $base64str
        //         ]

        //     ]
        // ];
        // $eirDataJson = json_encode($eirData, JSON_UNESCAPED_UNICODE);
        // // echo $eirDataJson;
        // // die();

        // $eirch = curl_init('https://1c-eir.eipc.center/eir_services/hs/Onv/order/library');
        // curl_setopt($eirch, CURLOPT_POST, 1);
        // // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST, '', '&'));
        // curl_setopt($eirch, CURLOPT_POSTFIELDS, $eirDataJson);
        // curl_setopt($eirch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));//???????
        // curl_setopt($eirch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($eirch, CURLOPT_SSL_VERIFYPEER, false);
        // curl_setopt($eirch, CURLOPT_HEADER, false);
        // $html = curl_exec($eirch);
        // $response = curl_getinfo($eirch, CURLINFO_HTTP_CODE);
        // $err = curl_error($eirch);
        // curl_close($eirch);
        // echo $html," ";

        return redirect()->route('publications.index')->with('success', $html . "Публикация успешно создана, Ответ eipc.center - " . curl_getinfo($ch, CURLINFO_HTTP_CODE));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $publication = Publication::with('authors')->find($id);
        // dd($publication);
        return view('publications.show', [
            'publication' => $publication
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $series = Serie::all();
        $filters = Filter::all();
        $publication = Publication::with('authors')->find($id);
        // dd($publication);
        return view('publications.edit', [
            'publication' => $publication,
            'filters' => $filters,
            'series' => $series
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
        $publication = Publication::find($id);
        $request->validate([
            'shortName' => 'required',
            'articleTitle' => 'required',
            'publicationTitle' => 'required',
            'annotation' => 'required',
            'publicationType' => 'required',
            'industry' => 'required',
            'accessType' => 'required',
            'publicationYear' => 'required|size:4',
            'authorList' => 'required|array',
            'authorList.*.name' => 'required|string',
        ]);
        // dd($request->authorList);
        $publication->shortName = $request->shortName;
        $publication->articleTitle = $request->articleTitle;
        $publication->publicationTitle = $request->publicationTitle;
        $publication->annotation = $request->annotation;
        $publication->publicationType = $request->publicationType;
        $publication->industry = $request->industry;
        $publication->accessType = $request->accessType;
        $publication->publicationYear = $request->publicationYear;
        $publication->user_id = Auth::id();
        $publication->save();
        $publication->filters()->sync($request->filters);
        $publication->series()->sync($request->series);
        PublicationAuthors::where('publication_id', $id)->delete();
        $authorsString = '';
        foreach ($request->authorList as $key => $value) {
            foreach ($value as $v) {
                $author = new PublicationAuthors([
                    'name' => $v,
                ]);
                $publication->authors()->save($author);
                $authorsString .= $v . " ";
                // array_push($eirAuthors, (object) ['fio' => $v]);
            }
        }
        $filters = [];
        foreach ($publication->filters as $filter) {
            array_push($filters, $filter->eipc_id);
            // dd($filter->eipc_id);
        }
        $series = [];
        foreach ($publication->series as $serie) {
            array_push($series, $serie->id);
            // dd($filter->eipc_id);
        }

        $ch = curl_init('http://eipc/scripts/update_material_from_lk.php');

        $data = [
            'lk_id' => $publication->id,
            'shortName' => $request->shortName,
            'articleTitle' => $request->articleTitle,
            'publicationTitle' => $request->publicationTitle,
            'annotation' => $request->annotation,
            // 'type' => $type,
            'publicationType' => $request->publicationType,
            'industry' => $request->industry,
            'accessType' => $request->accessType,
            'publicationYear' => $request->publicationYear,
            'authors' => $authorsString,
            'filters' => json_encode($filters),
            'series' => json_encode($series),
            // 'photo' => new \CURLFile($imagePath),
            // 'pdf_file' => $siteFile,
        ];
        // dd($data);
        curl_setopt($ch, CURLOPT_POST, 1);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST, '', '&'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        // $html = curl_exec($ch);
        curl_close($ch);

        return redirect()->route('publications.index')->with('success', "Публикация успешно изменена.");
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

    public function getSoftDeleted()
    {
        return view('publications.softdeleted', [
            "publications" => Publication::onlyTrashed()->orderBy('created_at', 'desc')->get()
        ]);
    }
}
