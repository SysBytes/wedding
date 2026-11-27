<?php

namespace App\Http\Controllers;

use App\Invited;
use Illuminate\Http\Request;

class InvitedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $confirmed = Invited::where('confirmed', 1)->count();

        $inviteds = Invited::all();
        return view('backoffice.invitado.index', compact('inviteds', 'confirmed'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $confirmed = Invited::where('confirmed', 1)->count();

        return view('backoffice.invitado.create', compact('confirmed'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $this->validate($request,[ 
            'invited' => 'required', 
        ]);

        $invited = Invited::create([
            'invited' => $request->invited,
            'qty'     => 1
        ]);

        return redirect()->route('invitado.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Invited  $invited
     * @return \Illuminate\Http\Response
     */
    public function show(Invited $invitado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Invited  $invited
     * @return \Illuminate\Http\Response
     */
    public function edit(Invited $invitado)
    {
        //
        $confirmed = Invited::where('confirmed', 1)->count();
        //$user = User::findOrFail($id);
        return view('backoffice.invitado.edit', compact('invitado', 'confirmed'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Invited  $invited
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invited $invitado)
    {
        //
        $this->validate($request,[ 
            'invited' => 'required', 
        ]);

        //$invited = Invited::findOrFail($id);

        $invitado->update([
            'invited'  => $request->invited
        ]);

        return redirect()->route('invitado.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Invited  $invited
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invited $invited)
    {
        //
    }
}
