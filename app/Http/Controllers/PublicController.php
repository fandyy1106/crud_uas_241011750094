<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        return view('pages.home');
    }

    public function campaigns(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $platform = trim((string) $request->query('platform', ''));

        $query = Campaign::query()->latest();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('platform', 'like', "%{$search}%")
                    ->orWhere('durasi', 'like', "%{$search}%")
                    ->orWhere('id_campaign', 'like', "%{$search}%");
            });
        }

        if ($platform !== '') {
            $query->where('platform', $platform);
        }

        $campaigns = $query->paginate(6)->withQueryString();
        $platforms = Campaign::select('platform')->distinct()->orderBy('platform')->pluck('platform');
        $totalCampaign = Campaign::count();
        $totalBiaya = Campaign::sum('biaya');

        return view('pages.campaigns', compact(
            'campaigns',
            'platforms',
            'search',
            'platform',
            'totalCampaign',
            'totalBiaya'
        ));
    }

    public function show(Campaign $campaign): View
    {
        $relatedCampaigns = Campaign::where('platform', $campaign->platform)
            ->where('id_campaign', '!=', $campaign->id_campaign)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.campaign-detail', compact('campaign', 'relatedCampaigns'));
    }
}
