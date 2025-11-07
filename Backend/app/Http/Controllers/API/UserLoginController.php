<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserLoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $userLogins = UserLogin::all();
        return response()->json($userLogins);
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
            'username' => 'required|string',
            'pc_name' => 'required|string',
            'is_active' => 'required|in:Y,N',
            'level' => 'required|in:User,Admin',
            'email' => 'required|email|unique:tbl_user_login,email',
        ]);

        $userLogin = UserLogin::create($request->all());
        return response()->json($userLogin, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $userLogin = UserLogin::findOrFail($id);
        return response()->json($userLogin);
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
        $userLogin = UserLogin::findOrFail($id);

        $request->validate([
            'username' => 'sometimes|required|string',
            'pc_name' => 'sometimes|required|string',
            'is_active' => 'sometimes|required|in:Y,N',
            'level' => 'sometimes|required|in:User,Admin',
            'email' => 'sometimes|required|email|unique:tbl_user_login,email,' . $id,
        ]);

        $userLogin->update($request->all());
        return response()->json($userLogin);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $userLogin = UserLogin::findOrFail($id);
        $userLogin->delete();
        return response()->json(['message' => 'UserLogin deleted successfully']);
    }
}
