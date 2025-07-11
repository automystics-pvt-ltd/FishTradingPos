<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function select($id)
    {
        session(['selected_place_id' => $id]);
        return redirect()->route('customers.index');
    }
}
