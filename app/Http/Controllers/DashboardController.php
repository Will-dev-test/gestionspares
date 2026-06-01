<?php

namespace App\Http\Controllers;

use App\Enums\RequestStatus;
use App\Models\SpareRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $stats = [
            'en_attente' => SpareRequest::where('status', RequestStatus::Pending)->count(),
            'a_sortir' => SpareRequest::query()
                ->whereNull('dispatched_at')
                ->whereIn('status', [RequestStatus::Approved, RequestStatus::PartiallyApproved])
                ->count(),
        ];

        return view('dashboard', compact('stats', 'user'));
    }
}
