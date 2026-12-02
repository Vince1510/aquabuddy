<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityUser;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        $communities = Community::all();

        return view('community', compact('communities'));
    }


}
