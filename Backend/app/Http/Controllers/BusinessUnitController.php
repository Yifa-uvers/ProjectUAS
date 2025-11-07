<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class BusinessUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $businessUnits = BusinessUnit::all();
        return view('BusinessUnit.index', compact('businessUnits'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('BusinessUnit.create');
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
            'site' => 'required|in:Batam,Jakarta',
            'default_is_active' => 'required|in:T,F',
            'email' => 'required|email|exists:tbl_user_login,email',
        ]);

        BusinessUnit::create($request->all());
        return redirect()->route('businessunit.index')->with('success', 'Business Unit created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $businessUnit = BusinessUnit::findOrFail($id);
        return view('BusinessUnit.show', compact('businessUnit'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $businessUnit = BusinessUnit::findOrFail($id);
        return view('BusinessUnit.edit', compact('businessUnit'));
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
        $businessUnit = BusinessUnit::findOrFail($id);

        $request->validate([
            'site' => 'sometimes|required|in:Batam,Jakarta',
            'default_is_active' => 'sometimes|required|in:T,F',
            'email' => 'sometimes|required|email|exists:tbl_user_login,email',
        ]);

        $businessUnit->update($request->all());
        return redirect()->route('businessunit.index')->with('success', 'Business Unit updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $businessUnit = BusinessUnit::findOrFail($id);
        $businessUnit->delete();
        return redirect()->route('businessunit.index')->with('success', 'Business Unit deleted successfully');
    }
}
