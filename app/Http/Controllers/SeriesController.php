<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeriesFormRequest;
use App\Models\Serie;
use \Illuminate\Http\Request;

class SeriesController extends Controller {
    public function index(Request $request) {
        $series = Serie::query()->orderBy('name')->get();
        $mensagemSucesso = session('mensagem.sucesso');
        $request->session()->forget('mensagem.sucesso');

        return view('series.index', ['series' => $series])
            ->with('mensagemSucesso', $mensagemSucesso);
    }

    public function create(Request $request) {
        return view('series.create');
    }

    public function store(SeriesFormRequest $request) {

        $serie = Serie::create($request->all());

        return redirect()->route('series.index')
            ->with('mensagem.sucesso', "Série '{$serie->name}' foi adicionada com sucesso!");
    }

    public function destroy(Serie $series) {
        $series->delete();

        return redirect()->route('series.index')
            ->with('mensagem.sucesso', "Série '{$series->name}' foi removida com sucesso!");

    }

    public function update(Serie $series, SeriesFormRequest $request) {

        $nomeAntigo = $series->name;

        $series->fill($request->all());
        $series->save();

        return redirect()->route('series.index')
            ->with('mensagem.sucesso', "Série '{$nomeAntigo}' foi atualizada para '{$series->name}'.'!");
    }
}
