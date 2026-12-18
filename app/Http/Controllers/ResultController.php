<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $resultado = $request->user()->result;

        if (! $resultado) {
            return redirect()->route('quiz.index');
        }

        $trilha = config('trilhas.'.$resultado->track);

        return view('resultado', compact('resultado', 'trilha'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->result?->delete();

        return redirect()->route('quiz.index');
    }
}
