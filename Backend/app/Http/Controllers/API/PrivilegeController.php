<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Privilege;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PrivilegeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $privileges = Privilege::with('menu')->get();
        return response()->json($privileges);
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
            'allowed_menu' => 'required|integer|exists:tbl_menu,id',
            'is_active' => 'required|in:Y,N',
            'view' => 'required|in:Y,N',
            'edit' => 'required|in:Y,N',
            'add' => 'required|in:Y,N',
            'delete' => 'required|in:Y,N',
        ]);

        $privilege = Privilege::create($request->all());
        return response()->json($privilege, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $privilege = Privilege::with('menu')->findOrFail($id);
        return response()->json($privilege);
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
        $privilege = Privilege::findOrFail($id);

        $request->validate([
            'email' => 'sometimes|required|email|exists:tbl_user_login,email',
            'allowed_menu' => 'sometimes|required|integer|exists:tbl_menu,id',
            'is_active' => 'sometimes|required|in:Y,N',
            'view' => 'sometimes|required|in:Y,N',
            'edit' => 'sometimes|required|in:Y,N',
            'add' => 'sometimes|required|in:Y,N',
            'delete' => 'sometimes|required|in:Y,N',
        ]);

        $privilege->update($request->all());
        return response()->json($privilege);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $privilege = Privilege::findOrFail($id);
        $privilege->delete();
        return response()->json(['message' => 'Privilege deleted successfully']);
    }
}
