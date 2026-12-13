<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Campaign;

class HomeController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();

        return view('home', compact('campaigns'));
    }

    public function collection()
    {
        $campaigns = Campaign::latest()->paginate(12);

        return view('public.collection', compact('campaigns'));
    }

    public function campaign(Request $request)
    {
        $campaigns = \App\Models\Campaign::query()
        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('nama_campaign', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('platform', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(8)
        ->withQueryString();

        return view('public.campaign', compact('campaigns'));
    }

    public function campaignDetail($id)
    {
        $campaign = Campaign::with('talents')->findOrFail($id);

        return view('public.campaign-detail', compact('campaign'));
    }
}