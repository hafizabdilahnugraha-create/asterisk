<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class TkpController extends Controller
{
    public function index()
    {
        $questions = Question::where('category', 'TKP')
            ->orderBy('number')
            ->get();

        $category = 'TKP';
        $submitRoute = route('tkp.submit');

        return view('latihan.soal', compact('questions', 'category', 'submitRoute'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        $questions = Question::where('category', 'TKP')
            ->orderBy('number')
            ->get();

        $totalScore = 0;
        foreach ($questions as $q) {
            $chosen = $answers[$q->id] ?? null;
            if ($chosen && isset($q->scores[$chosen])) {
                $totalScore += (int) $q->scores[$chosen];
            }
        }

        $category = 'TKP';
        $passingGrade = 166;
        $maxScore = 225;
        $passed = $totalScore >= $passingGrade;
        $indexRoute = route('tkp.index');

        return view('latihan.hasil', compact(
            'questions', 'answers', 'totalScore', 'passingGrade', 'maxScore', 'passed', 'category', 'indexRoute'
        ));
    }
}