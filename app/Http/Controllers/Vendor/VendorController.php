<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    public function index()
    {
        return view('vendor.index');
    }
    public function login()
    {
        return view('vendor.login.index');
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('vendor.login');
    }
    public function profile()
    {
        $id = Auth::user()->id;
        $adminData = Auth::user();
        return view('vendor.profile.index', compact('adminData'));
    }

    public function ProfileUpdate(Request $request)
    {
        $id = Auth::user()->id;

        $adminData = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $adminData->name = $request->name;
        $adminData->email = $request->email;
        $adminData->username = $request->username;
        $adminData->phone = $request->phone;
        $adminData->address = $request->address;

        if ($request->hasFile('photo')) {

            $file = $request->file('photo');

            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('upload/vendor_images'), $filename);

            // Delete old image
            if (
                $adminData->photo &&
                file_exists(public_path('upload/vendor_images/' . $adminData->photo))
            ) {

                unlink(public_path('upload/vendor_images/' . $adminData->photo));
            }

            $adminData->photo = $filename;
        }

        $adminData->save();

        $notification = [
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('vendor.profile');
    }
    public function ChangePassword()
    {
        return view('vendor.profile.change_password');
    }

    public function UpdatePassword(Request $request)
    {
        // Validation 
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        // Match The Old Password
        if (!Hash::check($request->old_password, auth::user()->password)) {
            return back()->with("error", "Old Password Doesn't Match!!");
        }

        // Update The new password 
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)

        ]);
        return back()->with("status", " Password Changed Successfully");
    }

    public function BecomeVendor()
    {
        return view('auth.become_vendor');
    } // End Mehtod 

    public function VendorRegister(Request $request)
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'vendor_join' => $request->vendor_join,
            'password' => Hash::make($request->password),
            'role' => 'vendor',
            'status' => 'inactive',
        ]);

        $notification = array(
            'message' => 'Vendor Registered Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('vendor.login')->with($notification);
    } // End Mehtod 

    public function InactiveVendor()
    {
        $inActiveVendor = User::where('status', 'inactive')->where('role', 'vendor')->latest()->get();
        return view('admin.vendor.inactive_vendor', compact('inActiveVendor'));
    } // End Mehtod 

    public function ActiveVendor()
    {
        $ActiveVendor = User::where('status', 'active')->where('role', 'vendor')->latest()->get();
        return view('admin.vendor.active_vendor', compact('ActiveVendor'));
    } // End Mehtod 


    public function InactiveVendorDetails($id)
    {

        $inactiveVendorDetails = User::findOrFail($id);
        return view('admin.vendor.inactive_vendor_details', compact('inactiveVendorDetails'));
    } // End Mehtod 

    public function ActiveVendorDetails($id)
    {

        $activeVendorDetails = User::findOrFail($id);
        return view('admin.vendor.active_vendor_details', compact('activeVendorDetails'));
    } // End Mehtod 



    public function ActiveVendorApprove($vendor_id)
    {
        $vendor = User::findOrFail($vendor_id);

        $vendor->update([
            'status' => 'active'
        ]);

        $notification = array(
            'message' => 'Vendor Active Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('active.vendor')->with($notification);
    } // End Method

    public function InActiveVendorApprove($vendor_id)
    {
        $vendor = User::findOrFail($vendor_id);

        $vendor->update([
            'status' => 'inactive'
        ]);

        $notification = array(
            'message' => 'Vendor Inactive Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('inactive.vendor')->with($notification);
    } // End Method
}
