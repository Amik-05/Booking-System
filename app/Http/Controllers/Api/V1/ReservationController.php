<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use OpenApi\Annotations as OA;
class ReservationController extends Controller
{
    /**
     * @OA\Post(
     *   path="/reservations",
     *   summary="Create reservation",
     *   tags={"Reservations"},
     *   security={{"sanctum":{}}},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"listing_id","start_date","end_date"},
     *       @OA\Property(property="listing_id", type="integer"),
     *       @OA\Property(property="start_date", type="string", example="2026-01-20"),
     *       @OA\Property(property="end_date", type="string", example="2026-01-23")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Reservation created")
     * )
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'client') {
            return response()->json(['message' => 'Only clients can book'], 403);
        }

        $validated = $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $listing = Listing::where('id', $validated['listing_id'])
            ->where('is_active', true)
            ->firstOrFail();

        // Проверка пересечения дат
        $overlap = Reservation::where('listing_id', $listing->id)
            ->where(function ($q) use ($validated) {
                $q->where('start_date', '<', $validated['end_date'])
                    ->where('end_date', '>', $validated['start_date']);
            })
            ->exists();

        if ($overlap) {
            return response()->json([
                'message' => 'Listing is not available for selected dates'
            ], 422);
        }

        $days = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        $totalPrice = $days * $listing->price;

        $reservation = Reservation::create([
            'user_id' => $request->user()->id,
            'listing_id' => $listing->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_price' => $totalPrice,
            'currency' => $listing->currency,
            'status' => 'confirmed',
        ]);

        return response()->json($reservation, 201);
    }

    public function myReservations(Request $request)
    {
        return response()->json(
            Reservation::with('listing')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }


    public function cancel(Request $request, Reservation $reservation)
    {
        if ($reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $reservation->update([
            'status' => 'cancelled'
        ]);

        return response()->json([
            'message' => 'Reservation cancelled'
        ]);
    }


}
