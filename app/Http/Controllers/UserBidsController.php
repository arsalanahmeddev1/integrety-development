<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bid;

class UserBidsController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $query = Bid::with(['jobPost', 'electrician'])
            ->where('user_id', Auth::id())
            ->latest();

        if (in_array($status, ['pending', 'accepted', 'rejected', 'completed'])) {
            $query->where('status', $status);
        }

        $bids = $query->paginate(10);

        return view('website.user-dashboard.received-bids', compact('bids', 'status'));
    }
}


