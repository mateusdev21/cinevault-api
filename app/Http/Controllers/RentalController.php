<?php

namespace App\Http\Controllers;

use App\Http\Resources\RentalResource;
use App\Http\Requests\StoreRentalRequest;
use App\Http\Requests\ReturnRentalRequest;
use App\Http\Requests\CancelRentalRequest;
use App\Models\Rental;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\RentalItem;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function index()
    {
        try {
            $users = Rental::latest()->paginate(10);

            return response()->json([
                'message' => 'Rentals retrieved successfully',
                'data' => RentalResource::collection($users)
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Rental $rental)
    {
        try {
            $rental->load(['user', 'items.product', 'payment']);

            return response()->json([
                'message' => 'Rental retrieved successfully',
                'data' => new RentalResource($rental)
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch rental',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreRentalRequest $request)
    {
        try {
            DB::beginTransaction();

            $rental = Rental::create([
                'user_id' => $request->user()->id,
                'rental_date' => now(),
                'rental_days' => $request->rental_days,
                'status' => 'pending',
                'base_amount' => 0,
                'penalty_amount' => 0,
                'total_amount' => 0,
            ]);

            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                RentalItem::create([
                    'rental_id' => $rental->id,
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'price_per_day' => $product->rental_price_per_day,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Rental created successfully',
                'data' => $rental->load('items')
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create rental',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function confirm(Rental $rental)
    {
        try {

            if ($rental->status !== 'pending') {
                return response()->json([
                    'message' => 'Rental cannot be confirmed'
                ], 400);
            }

            DB::beginTransaction();

            $rental->load('items.product');

            $baseAmount = 0;
            $rentalDays = $rental->rental_days;

            foreach ($rental->items as $item) {

                $product = Product::lockForUpdate()->find($item->product_id);

                if ($product->stock_available < 1) {
                    throw new Exception("Stock not sufficient for product {$product->name}");
                }

                $product->decrement('stock_available', 1);

                $baseAmount += $item->price_per_day * $rentalDays;
            }

            $rental->update([
                'status' => 'active',
                'due_date' => now()->addDays($rentalDays),
                'base_amount' => $baseAmount,
                'total_amount' => $baseAmount,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Rental confirmed successfully',
                'data' => $rental->fresh()->load('items.product')
            ]);
        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Failed to confirm rental',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function reject($id)
    {
        DB::beginTransaction();

        try {
            $rental = Rental::findOrFail($id);

            if ($rental->status !== 'pending') {
                return response()->json([
                    'message' => 'Rental cannot be rejected.'
                ], 400);
            }

            $rental->status = 'rejected';
            $rental->rejected_at = now();
            $rental->save();

            DB::commit();

            return response()->json([
                'message' => 'Rental rejected successfully.',
                'data' => $rental
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to reject rental.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function return(ReturnRentalRequest $request, Rental $rental)
    {
        try {

            if ($rental->status !== 'active') {
                return response()->json([
                    'message' => 'Rental cannot be returned'
                ], 400);
            }

            DB::beginTransaction();

            $rental->load('items.product');

            $penalty = 0;
            $status = 'returned';
            // $dummydate = Carbon::parse("2026-02-20");

            // if ($dummydate->greaterThan($rental->due_date)) {
            if (now()->greaterThan($rental->due_date)) {
                $status = 'late';
                $lateDays = now()->diffInDays($rental->due_date);
                // $lateDays = $rental->due_date->diffInDays($dummydate);
                $penaltyPerDay = 3000;
                $penalty = $lateDays * $penaltyPerDay;
            }

            foreach ($rental->items as $item) {
                $item->product->increment('stock_available', 1);
            }

            $rental->update([
                'return_date' => now(),
                // 'return_date' => $dummydate,
                'penalty_amount' => $penalty,
                'total_amount' => $rental->total_amount + $penalty,
                'status' => $status
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Rental returned successfully',
                'data' => $rental->fresh()->load('items.product')
            ]);
        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Failed to return rental',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
