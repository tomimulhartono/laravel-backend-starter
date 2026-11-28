<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionController extends Controller
{
    public const STATUSES = ['PENDING', 'SUCCESS', 'CANCELLED', 'FAILED', 'SHIPPING', 'SHIPPED'];

    public function index()
    {
        if (request()->ajax()) {
            return DataTables::of(Subscription::with(['user']))
                ->addColumn('action', fn (Subscription $item) => view('pages.dashboard.subscription.actions', compact('item'))->render())
                ->editColumn('payment_total', fn (Subscription $item) => number_format($item->payment_total))
                ->rawColumns(['action'])
                ->make();
        }

        return view('pages.dashboard.subscription.index');
    }

    public function show(Subscription $subscription): View
    {
        return view('pages.dashboard.subscription.show', ['subscription' => $subscription->load('user')]);
    }

    public function edit(Subscription $subscription): View
    {
        return view('pages.dashboard.subscription.edit', ['item' => $subscription]);
    }

    public function update(Request $request, Subscription $subscription): RedirectResponse
    {
        $subscription->update($request->validate([
            'payment_status' => ['required', Rule::in(self::STATUSES)],
        ]));

        return redirect()->route('dashboard.subscription.index');
    }
}
