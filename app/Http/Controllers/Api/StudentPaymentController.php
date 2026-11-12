<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Course;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StudentPaymentController extends Controller
{
    /** Public: the methods and account details shown on a paid course. */
    public function methods(PaymentService $payments): JsonResponse
    {
        $data = collect($payments->availableMethods())
            ->map(fn (array $method, string $key): array => ['key' => $key] + $method)
            ->values();

        return response()->json(['data' => $data]);
    }

    public function index(Request $request): JsonResponse
    {
        $payments = $request->user('student')->payments()->with('course')->latest()->get();

        return PaymentResource::collection($payments)->response();
    }

    public function store(Request $request, Course $course, PaymentService $payments): JsonResponse
    {
        $student = $request->user('student');

        Gate::forUser($student)->authorize('pay', $course);

        $data = $request->validate([
            'method' => ['required', 'string', 'max:40'],
            'reference' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
            // Raster images or PDF only: no SVG/HTML that could run script.
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $payment = $payments->submit(
            $student,
            $course,
            $data['method'],
            $data['reference'] ?? null,
            $data['note'] ?? null,
            $request->file('receipt'),
        );

        return (new PaymentResource($payment->load('course')))->response()->setStatusCode(201);
    }
}
