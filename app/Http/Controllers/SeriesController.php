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

        return view('series.index', ['series' => $series]);
    }

    public function create(Request $request) {
        return view('series.create');
    }
}
