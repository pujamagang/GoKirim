<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class RedirectController extends Controller
{

public function redirect()
{

$user = Auth::user();

if($user->role == 'admin'){
return redirect('/admin/dashboard');
}

if($user->role == 'driver'){
return redirect('/driver/dashboard');
}

if($user->role == 'customer'){
return redirect('/customer/dashboard');
}

}

}