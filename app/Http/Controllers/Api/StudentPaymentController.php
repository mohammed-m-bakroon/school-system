<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Course;
use App\Models\PaymentMethod;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StudentPaymentController extends Controller
{
    /** Public: the active methods and their account details. */
    public function methods(PaymentService $payments): JsonResponse
    {
        return response()->json(['data' => $payments->availableMethods()->map(fn (PaymentMethod $method): array => [
            'id' => $method->id,
            'name' => $method->name,
            'instructions' => $method->instructions,
            'logo_url' => $method->logoUrl(),
            'requires_reference' => $method->requires_reference,
            'requires_receipt' => $method->requires_receipt,
        ])->values()]);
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
            'payment_method_id' => ['required', 'integer'],
            'reference' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
            // Raster images or PDF only: no SVG/HTML that could run script.
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $payment = $payments->submit(
            $student,
            $course,
            (int) $data['payment_method_id'],
            $data['reference'] ?? null,
            $data['note'] ?? null,
            $request->file('receipt'),
        );

        return (new PaymentResource($payment->load('course')))->response()->setStatusCode(201);
    }
}
