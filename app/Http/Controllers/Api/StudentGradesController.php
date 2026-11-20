<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\GradebookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The student's own results in every course they are enrolled in. */
class StudentGradesController extends Controller
{
    public function __invoke(Request $request, GradebookService $gradebook): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        return response()->json(['data' => $gradebook->forStudent($student)])
            ->header('Cache-Control', 'private, no-store');
    }
}
