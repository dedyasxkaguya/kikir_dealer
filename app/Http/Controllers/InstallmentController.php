<?php

namespace App\Http\Controllers;

use App\Models\installment;
use Illuminate\Http\Request;

class InstallmentController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => installment::all(),
        ]);
    }

    public function storeData(Request $request)
    {
        $data = new installment;
        $data->name = $request->name;
        $data->id_number = $request->id_number;
        $data->date_of_birth = $request->date_of_birth;
        $data->job = $request->job;
        $data->wage = $request->wage;
        $data->card_number = $request->card_number;
        $data->card_name = $request->card_name;

        $data->save();

        return response()->json([
            "status"=>"success",
            "data"=>$data,
            "kondisi"=>$data->status
        ]);
    }
}
