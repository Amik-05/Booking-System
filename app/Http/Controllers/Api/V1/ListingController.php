<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;
class ListingController extends Controller
{
    /**
     * @OA\Get(
     *   path="/listings",
     *   summary="Get listings",
     *   tags={"Listings"},
     *   @OA\Parameter(
     *     name="type",
     *     in="query",
     *     @OA\Schema(type="string")
     *   ),
     *   @OA\Parameter(
     *     name="location",
     *     in="query",
     *     @OA\Schema(type="string")
     *   ),
     *   @OA\Response(response=200, description="List of listings")
     * )
     */
    /**
     * @OA\Post(
     *   path="/listings",
     *   summary="Create listing",
     *   tags={"Listings"},
     *   security={{"sanctum":{}}},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"type","title","price"},
     *       @OA\Property(property="type", type="string", example="hotel"),
     *       @OA\Property(property="title", type="string"),
     *       @OA\Property(property="price", type="number", example=100)
     *     )
     *   ),
     *   @OA\Response(response=201, description="Listing created")
     * )
     */

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'type' => 'required|in:hotel,car,service',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'string|size:3',
            'location' => 'nullable|string|max:255',
        ]);

        $listing = Listing::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($listing, 201);
    }

    public function index(Request $request)
    {
        $query = Listing::query()->where('is_active', true);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('location')) {
            $query->where('location', 'LIKE', "%{$request->location}%");
        }

        return response()->json(
            $query->latest()->paginate(10)
        );
    }

    public function show(Listing $listing)
    {
        return response()->json($listing);
    }
    public function update(Request $request, Listing $listing)
    {
        if (
            $request->user()->id !== $listing->user_id &&
            $request->user()->role !== 'admin'
        ) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $listing->update(
            $request->only([
                'title',
                'description',
                'price',
                'currency',
                'location',
                'is_active',
            ])
        );

        return response()->json($listing);
    }
    public function destroy(Request $request, Listing $listing)
    {
        if (
            $request->user()->id !== $listing->user_id &&
            $request->user()->role !== 'admin'
        ) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $listing->delete();

        return response()->json(['message' => 'Deleted']);
    }


}
