<?php

namespace App\Http\Controllers;

use App\Models\Result;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        return view('quiz.index', ['perguntas' => config('quiz.perguntas')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $perguntas = config('quiz.perguntas');
        $validated = $request->validate([
            'respostas' => ['required', 'array', 'size:'.count($perguntas)],
            'respostas.*' => ['required', 'integer', 'min:0'],
        ]);

        $pontuacao = [
            'frontend' => 0,
            'backend' => 0,
            'dados' => 0,
            'seguranca' => 0,
            'suporte' => 0,
        ];

        foreach ($perguntas as $indicePergunta => $pergunta) {
            $indiceOpcao = $validated['respostas'][$indicePergunta] ?? null;

            if (! isset($pergunta['opcoes'][$indiceOpcao])) {
                return back()->withErrors(['respostas' => 'Uma das respostas enviadas é inválida.']);
            }

            foreach ($pergunta['opcoes'][$indiceOpcao]['pontos'] as $trilha => $pontos) {
                $pontuacao[$trilha] += $pontos;
            }
        }

        arsort($pontuacao);
        $trilhaVencedora = array_key_first($pontuacao);

        Result::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['track' => $trilhaVencedora, 'scores' => $pontuacao]
        );

        return redirect()->route('resultado.show');
    }
}
