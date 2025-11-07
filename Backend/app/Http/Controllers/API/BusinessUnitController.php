<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BusinessUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $businessUnits = BusinessUnit::all();
        return response()->json($businessUnits);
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
            'site' => 'required|in:Batam,Jakarta',
            'default_is_active' => 'required|in:T,F',
            'email' => 'required|email|exists:tbl_user_login,email',
        ]);

        $businessUnit = BusinessUnit::create($request->all());
        return response()->json($businessUnit, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $businessUnit = BusinessUnit::findOrFail($id);
        return response()->json($businessUnit);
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
        $businessUnit = BusinessUnit::findOrFail($id);

        $request->validate([
            'site' => 'sometimes|required|in:Batam,Jakarta',
            'default_is_active' => 'sometimes|required|in:T,F',
            'email' => 'sometimes|required|email|exists:tbl_user_login,email',
        ]);

        $businessUnit->update($request->all());
        return response()->json($businessUnit);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $businessUnit = BusinessUnit::findOrFail($id);
        $businessUnit->delete();
        return response()->json(['message' => 'Business Unit deleted successfully']);
    }
}
