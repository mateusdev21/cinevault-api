<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Rental $rental)
    {
        try {

            if ($request->amount_paid < $rental->total_amount) {
                return response()->json([
                    'message' => 'Insufficient payment amount',
                    'data' => null
                ], 400);
            }

            DB::beginTransaction();

            $payment = Payment::create([
                'rental_id' => $rental->id,
                'total_amount' => $rental->total_amount,
                'payment_method' => $request->payment_method,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $request->amount_paid - $rental->total_amount,
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            $rental->update([
                'status' => 'completed',
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Payment processed successfully',
                'data' => new PaymentResource($payment)
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Payment failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            $payments = Payment::latest()->paginate(10);

            return response()->json([
                'message' => 'Payments retrieved successfully',                                                                                                         
                'data' => PaymentResource::collection($payments)
            ], 200);                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
        } catch (Exception $e) {                
            return response()->json([
                'message' => 'Failed to fetch payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Payment $payment)
    {
        try {
            return response()->json([
                'message' => 'Payment retrieved successfully',
                'data' => new PaymentResource($payment)
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
