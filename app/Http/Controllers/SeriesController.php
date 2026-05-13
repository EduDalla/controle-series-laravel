<?php

namespace App\Http\Controllers;

use \Illuminate\Http\Request;

class SeriesController extends Controller {
    public function index(Request $request) {
        $series = [
            'Punisher',
            'Lost',
            'Breaking Baf'
        ];

        return view('series.listar-series', ['series' => $series]);
    }
}
