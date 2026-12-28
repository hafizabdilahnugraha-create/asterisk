<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class TwkController extends Controller
{
    public function index()
    {
        $questions = Question::where('category', 'TWK')
            ->orderBy('number')
            ->get();

        $category = 'TWK';
        $submitRoute = route('twk.submit');

        return view('latihan.soal', compact('questions', 'category', 'submitRoute'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        $questions = Question::where('category', 'TWK')
            ->orderBy('number')
            ->get();

        $totalScore = 0;
        foreach ($questions as $q) {
            $chosen = $answers[$q->id] ?? null;
            if ($chosen && isset($q->scores[$chosen])) {
                $totalScore += (int) $q->scores[$chosen];
            }
        }

        $category = 'TWK';
        $passingGrade = 65;
        $maxScore = 150;
        $passed = $totalScore >= $passingGrade;
        $indexRoute = route('twk.index');

        return view('latihan.hasil', compact(
            'questions', 'answers', 'totalScore', 'passingGrade', 'maxScore', 'passed', 'category', 'indexRoute'
        ));
    }
}