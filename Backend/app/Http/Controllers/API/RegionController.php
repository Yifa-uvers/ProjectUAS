<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $regions = Region::all();
        return response()->json($regions);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:tbl_user_login,email',
            'allowed_site' => 'required|in:Batam,Jakarta',
            'allowed_db' => 'required|integer',
        ]);

        $region = Region::create($request->all());
        return response()->json($region, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $region = Region::findOrFail($id);
        return response()->json($region);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $region = Region::findOrFail($id);

        $request->validate([
            'email' => 'sometimes|required|email|exists:tbl_user_login,email',
            'allowed_site' => 'sometimes|required|in:Batam,Jakarta',
            'allowed_db' => 'sometimes|required|integer',
        ]);

        $region->update($request->all());
        return response()->json($region);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $region = Region::findOrFail($id);
        $region->delete();
        return response()->json(['message' => 'Region deleted successfully']);
    }
}
