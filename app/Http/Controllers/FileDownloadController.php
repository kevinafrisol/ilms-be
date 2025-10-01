<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileDownloadController extends Controller
{

    public function download(Request $request){
        if(is_file(storage_path('app/public/'.$request->input('file')))){
            return response()->download(storage_path('app/public/'.$request->input('file')))->deleteFileAfterSend();
        } else {
            abort(404);
        }
    }
}
