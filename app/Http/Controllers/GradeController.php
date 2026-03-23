<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function showForm()
    {
        return view('grade_form');
    }

    public function calculate(Request $request)
    {
        // รับค่าคะแนนทั้ง 3 ส่วน
        $collect = $request->collect_score;
        $mid = $request->mid_score;
        $final = $request->final_score;

        // รวมคะแนน
        $totalScore = $collect + $mid + $final;

        // ตรรกะตัดเกรด
        if ($totalScore >= 80)
            $grade = "A";
        else if ($totalScore >= 70)
            $grade = "B";
        else if ($totalScore >= 60)
            $grade = "C";
        else if ($totalScore >= 50)
            $grade = "D";
        else
            $grade = "F";

        return view('grade_result', compact('collect', 'mid', 'final', 'totalScore', 'grade'));
    }
}