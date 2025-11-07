<?php

namespace App\Http\Controllers;

use App\Models\Privilege;
use App\Models\Menu;
use Illuminate\Http\Request;

class PrivilegeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $privileges = Privilege::with('menu')->get();
        return view('Privilege.index', compact('privileges'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $menus = Menu::all();
        return view('Privilege.create', compact('menus'));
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
            'email' => 'required|email|exists:tbl_user_login,email',
            'allowed_menu' => 'required|integer|exists:tbl_menu,id',
            'is_active' => 'required|in:Y,N',
            'view' => 'required|in:Y,N',
            'edit' => 'required|in:Y,N',
            'add' => 'required|in:Y,N',
            'delete' => 'required|in:Y,N',
        ]);

        Privilege::create($request->all());
        return redirect()->route('privilege.index')->with('success', 'Privilege created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $privilege = Privilege::with('menu')->findOrFail($id);
        return view('Privilege.show', compact('privilege'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $privilege = Privilege::findOrFail($id);
        $menus = Menu::all();
        return view('Privilege.edit', compact('privilege', 'menus'));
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
        return redirect()->route('privilege.index')->with('success', 'Privilege updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $privilege = Privilege::findOrFail($id);
        $privilege->delete();
        return redirect()->route('privilege.index')->with('success', 'Privilege deleted successfully');
    }
}
