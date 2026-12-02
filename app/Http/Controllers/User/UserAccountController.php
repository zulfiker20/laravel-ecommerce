<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserAccountController extends Controller
{
    public function UserAccount()
    {
         $userData = auth()->user();
        return view('frontend.userdashboard.account_details', compact('userData'));
    } // End Method 
}
