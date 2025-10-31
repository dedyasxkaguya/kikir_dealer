<?php

namespace App\Http\Controllers;

use App\Models\Information;
use App\Models\User;
use Illuminate\Http\Request;

class informationController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Information::all(),
        ], 201);
    }

    public function storeData(Request $request)
    {
        $data = new Information();
        $data->full_name = $request->full_name;
        $data->date_of_birth = $request->date_of_birth;
        $data->job = $request->job;
        $data->wage = $request->wage;
        $data->id_number = $request->id_number;
        // $data->credit_card = $request->credit_card;
        $data->credit_card_name=$request->credit_card_name;
        $data->credit_card_number=$request->credit_card_number;

        $data->save();

        return response()->json([
            'status' => 'succcess',
            'data' => $data,
        ], 201);
    }
}
