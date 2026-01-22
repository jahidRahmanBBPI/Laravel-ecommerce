<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    function edit_profile(){
        return view('backend.user.edit_profile');
    }
    function update_profile(Request $request){
        if($request->photo){
            $request->validate([
                'photo'=>'mimes:png,jpg|max:2048'
            ]);

            if(Auth::user()->photo != null){
                $delete_from = public_path('uploads/user/'.Auth::user()->photo);
                unlink($delete_from);
            }
            $extension = $request->photo->extension();
            $file_name = uniqid().'.'. $extension;

            // create image manager with desired driver
            $manager = new ImageManager(new Driver());

            // read image from file system
            $image = $manager->read($request->photo);

            // resize image proportionally to 300px width
            // $image->scale(width: 300);

            // save modified image in new format
            $image->save(public_path('uploads/user/'.$file_name));

            User::find(Auth::id())->update([
                'name'=>$request->name,
                'photo'=>$file_name,
            ]);
            return back()->with('success', 'Profile Updated');

        }else{
            User::find(Auth::id())->update([
                'name'=>$request->name,
            ]);
            return back()->with('success', 'Profile Updated');
        }
    }

    function update_password(Request $request){
        $request->validate([
            'current_password'=>'required',
            'password'=>[
                'required',
                'confirmed',
                Password::min(8)
                ],
            'password_confirmation'=>'required',
        ]);
        if(Hash::check($request->current_password, Auth::user()->password)){
            User::find(Auth::id())->update([
                'password'=>bcrypt($request->password),
            ]);
            return back()->with('pass_update', 'password updated');
        }else{
            return back()->with('wrong', 'Current password does not match');
        }
    }
}
