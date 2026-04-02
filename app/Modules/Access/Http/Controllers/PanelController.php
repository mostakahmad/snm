<?php

namespace App\Modules\Access\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function home(): RedirectResponse
    {
        $user = request()->user();

        if ($user?->hasRole('super_admin')) {
            return redirect()->route('dashboard');
        }

        if ($user?->hasRole('owner')) {
            return redirect()->route('panel.owner');
        }

        if ($user?->hasRole('accountant')) {
            return redirect()->route('panel.accountant');
        }

        if ($user?->hasRole('cashier')) {
            return redirect()->route('panel.cashier');
        }

        if ($user?->hasRole('guardian')) {
            return redirect()->route('panel.guardian');
        }

        if ($user?->hasRole('employee')) {
            return redirect()->route('panel.employee');
        }

        return redirect()->route('dashboard');
    }

    public function owner(): View
    {
        return view('access::panels.owner');
    }

    public function accountant(): View
    {
        return view('access::panels.accountant');
    }

    public function cashier(): View
    {
        return view('access::panels.cashier');
    }

    public function guardian(): View
    {
        return view('access::panels.guardian');
    }

    public function employee(): View
    {
        return view('access::panels.employee');
    }
}

