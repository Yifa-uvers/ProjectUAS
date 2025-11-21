<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Master;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $masters = Master::with(['userLogin', 'details'])->get();
        return response()->json($masters);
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $master = Master::create($request->all());
        return response()->json($master, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $master = Master::with(['userLogin', 'details'])->findOrFail($id);
        return response()->json($master);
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
            'email' => 'sometimes|required|email|exists:tbl_user_login,email',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $master = Master::findOrFail($id);
        $master->update($request->all());
        return response()->json($master);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $master = Master::findOrFail($id);
        $master->delete();
        return response()->json(['message' => 'Master deleted successfully']);
    }
}
