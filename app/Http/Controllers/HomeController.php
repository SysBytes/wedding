<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Invitation;
use App\Invited;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {

        //dd($request->session()->get('invitation_code'));
        if(session()->has('invitation_code')) {
            $invitation_code = $request->session()->get('invitation_code');
            $invitation = Invitation::where('code', $invitation_code)->first();

            //dd($invitation);
            $dir = './galeria/';
            $images = scandir($dir, 0);
            $images = array_diff($images, array('.', '..', '.DS_Store', 'thumbnails'));
            
            sort($images, SORT_NATURAL);
            
            return view('index', compact('images', 'invitation'));
        } else {
            return redirect()->route('invitacion');
        }
    }

    public function login()
    {
            
        return view('login');
    }

    public function logout()
    {
        session()->forget('invitation_code');
        return redirect()->route('invitacion');
    }

    public function validar(Request $request)
    {

        if(!empty($request->invitation_code))
        {
            //Reviso si existe esta invitación
            $invitation = Invitation::where('code', $request->invitation_code)->first();
            if(empty($invitation))
            {
                $request->session()->flash('no-invitation', 'El código de invitación no es válido'); 
                return redirect()->route('invitacion');
            } else {
                session(['invitation_code' => $request->invitation_code]);
                return redirect()->route('home');
            }
        } else {
            return redirect()->route('invitacion');
        }
        
    }

    public function confirmed($invited)
    {
        
        Invited::findOrFail($invited)->update([
                                    'confirmed' => 1]);

        return true;
    }
}
