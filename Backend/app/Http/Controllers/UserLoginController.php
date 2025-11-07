<?php

namespace App\Http\Controllers;

use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserLoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $userLogins = UserLogin::all();
        return view('Userlogin.index', compact('userLogins'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('Userlogin.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'pc_name' => 'required|string',
            'is_active' => 'required|in:Y,N',
            'level' => 'required|in:User,Admin',
            'email' => 'required|email|unique:tbl_user_login,email',
        ]);

        UserLogin::create($request->all());
        return redirect()->route('userlogin.index')->with('success', 'UserLogin created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $userLogin = UserLogin::findOrFail($id);
        return view('Userlogin.show', compact('userLogin'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $userLogin = UserLogin::findOrFail($id);
        return view('Userlogin.edit', compact('userLogin'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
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
        return redirect()->route('userlogin.index')->with('success', 'UserLogin updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $userLogin = UserLogin::findOrFail($id);
        $userLogin->delete();
        return redirect()->route('userlogin.index')->with('success', 'UserLogin deleted successfully');
    }
}
