<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class TiuController extends Controller
{
    public function index()
    {
        $questions = Question::where('category', 'TIU')
            ->orderBy('number')
            ->get();

        $category = 'TIU';
        $submitRoute = route('tiu.submit');

        return view('latihan.soal', compact('questions', 'category', 'submitRoute'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        $questions = Question::where('category', 'TIU')
            ->orderBy('number')
            ->get();

        $totalScore = 0;
        foreach ($questions as $q) {
            $chosen = $answers[$q->id] ?? null;
            if ($chosen && isset($q->scores[$chosen])) {
                $totalScore += (int) $q->scores[$chosen];
            }
        }

        $category = 'TIU';
        $passingGrade = 80;
        $maxScore = 175;
        $passed = $totalScore >= $passingGrade;
        $indexRoute = route('tiu.index');

        return view('latihan.hasil', compact(
            'questions', 'answers', 'totalScore', 'passingGrade', 'maxScore', 'passed', 'category', 'indexRoute'
        ));
    }
}