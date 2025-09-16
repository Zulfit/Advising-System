<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HeaderComposer
{
    public function compose(View $view)
    {
        $user = Auth::user(); // You can also query more data here
        $view->with('authUser', $user);
    }
}

