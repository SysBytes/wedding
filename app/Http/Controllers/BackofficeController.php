<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Invited;
use App\Invitation;
use Auth;

class BackofficeController extends Controller
{
    //
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $confirmed = Invited::where('confirmed', 1)->count();

        $invitations = Invitation::all();
        return view('backoffice.index', compact('invitations', 'confirmed'));
    }


    public function invitar()
    {
        $confirmed = Invited::where('confirmed', 1)->count();
        
        $inviteds = Invited::where('status', 0)->get();
        return view('backoffice.invitar', compact('inviteds', 'confirmed'));
    }

    public function create(Request $request)
    {
        $this->validate($request,[ 
            'invited_1' => 'required', 
        ]);

        $code = date("jHis",strtotime(now()));

        $invitation = Invitation::create([
            'code'      => $code,
            'invited_1' => $request->invited_1
        ]);

        Invited::findOrFail($request->invited_1)->update([
                                    'status' => 1]);

        $newID = $invitation->invitation_id;
        if(!empty($request->invited_2)){
            $invitation = Invitation::findOrFail($newID);
            $invitation->update([
                'invited_2' => $request->invited_2
            ]);

            Invited::findOrFail($request->invited_2)->update([
                                    'status' => 1]);
        }

        if(!empty($request->invited_3)){
            $invitation = Invitation::findOrFail($newID);
            $invitation->update([
                'invited_3' => $request->invited_3
            ]);

            Invited::findOrFail($request->invited_3)->update([
                                    'status' => 1]);
        }

        if(!empty($request->invited_4)){
            $invitation = Invitation::findOrFail($newID);
            $invitation->update([
                'invited_4' => $request->invited_4
            ]);

            Invited::findOrFail($request->invited_4)->update([
                                    'status' => 1]);
        }

        if(!empty($request->invited_5)){
            $invitation = Invitation::findOrFail($newID);
            $invitation->update([
                'invited_5' => $request->invited_5
            ]);

            Invited::findOrFail($request->invited_5)->update([
                                    'status' => 1]);
        }
        
        return redirect()->route('backoffice.dashboard');
    }
}
