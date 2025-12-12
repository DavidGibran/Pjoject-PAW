<?php

namespace App\Http\Controllers;

use App\Models\DavidGibran;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class DavidGibranController extends Controller
{
    //Read Data
    public function adminIndex(Request $request)
    {
    $alldata = DavidGibran::paginate(5);
    return view('index', ['data' => $alldata]);
    }

    public function adminAdd(){
        return view('add');
    }

    public function adminEdit($id){
        
        $dataEdit = davidGibran::find($id);
        return view('edit', ['data'=>$dataEdit]);
    }
    


    //Create Data
    public function AddAdmin(Request $request){
        $newdata = new DavidGibran();

        $newdata->nama_wisata = $request->nama_wisata;
        $newdata->lokasi = $request->lokasi;
        $newdata->deskripsi = $request->deskripsi;
        $newdata->harga = $request->harga;

        $newdata->save();

        return redirect('/adminIndex');
    }

    // UPTADE DATA
    public function EditAdmin(Request $request){
        DavidGibran::where('id', $request->id)->update([

            'nama_wisata'=>$request->nama_wisata,
            'lokasi'=>$request->lokasi,
            'deskripsi'=>$request->deskripsi,
            'harga'=>$request->harga,
        ]);
        return redirect('/adminIndex');
    }

    // DELETE DATA
    public function DeleteAdmin($id){

        $dataDelete = DavidGibran::find($id);
        $dataDelete->delete();
        return redirect('/adminIndex');
    }

}
