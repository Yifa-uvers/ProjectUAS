<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Detail;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $details = Detail::with('master')->get();
        return response()->json($details);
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
            'master_id' => 'required|exists:tbl_master,id',
            'item_name' => 'required|string|max:255',
            'site' => 'required|in:Batam,Jakarta',
            'value' => 'required|string|max:255',
        ]);

        $detail = Detail::create($request->all());
        return response()->json($detail, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $detail = Detail::with('master')->findOrFail($id);
        return response()->json($detail);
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
        $request->validate([
            'master_id' => 'sometimes|required|exists:tbl_master,id',
            'item_name' => 'sometimes|required|string|max:255',
            'site' => 'sometimes|required|in:Batam,Jakarta',
            'value' => 'sometimes|required|string|max:255',
        ]);

        $detail = Detail::findOrFail($id);
        $detail->update($request->all());
        return response()->json($detail);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $detail = Detail::findOrFail($id);
        $detail->delete();
        return response()->json(['message' => 'Detail deleted successfully']);
    }

    /**
     * Get details by master_id
     *
     * @param  int  $masterId
     * @return JsonResponse
     */
    public function getByMaster($masterId): JsonResponse
    {
        $details = Detail::where('master_id', $masterId)->get();
        return response()->json($details);
    }
}
