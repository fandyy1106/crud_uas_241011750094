<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::latest()->get();
        $totalCampaign = $campaigns->count();
        $totalBiaya = $campaigns->sum('biaya');
        $totalPlatform = $campaigns->pluck('platform')->unique()->count();
        $rataBiaya = $totalCampaign > 0 ? $totalBiaya / $totalCampaign : 0;
        $topCampaign = $campaigns->sortByDesc('biaya')->first();
        $platformGroups = $campaigns
            ->groupBy('platform')
            ->map(fn ($items) => [
                'jumlah' => $items->count(),
                'biaya' => $items->sum('biaya'),
            ])
            ->sortKeys();

        return view('admin.campaigns.index', compact(
            'campaigns',
            'totalCampaign',
            'totalBiaya',
            'totalPlatform',
            'rataBiaya',
            'topCampaign',
            'platformGroups'
        ));
    }

    public function create(): View
    {
        return view('admin.campaigns.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_campaign' => ['required', 'string', 'max:20', 'unique:campaigns,id_campaign'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_produk' => ['required', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:50'],
            'biaya' => ['required', 'numeric', 'min:0'],
        ], $this->validationMessages());

        $validated['gambar'] = $request->file('gambar')->store('campaigns', 'public');

        Campaign::create($validated);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Data campaign berhasil ditambahkan.');
    }

    public function edit(Campaign $campaign): View
    {
        return view('admin.campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validate([
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_produk' => ['required', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:50'],
            'biaya' => ['required', 'numeric', 'min:0'],
        ], $this->validationMessages());

        if ($request->hasFile('gambar')) {
            if ($campaign->gambar && Storage::disk('public')->exists($campaign->gambar)) {
                Storage::disk('public')->delete($campaign->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('campaigns', 'public');
        }

        $campaign->update($validated);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Data campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        if ($campaign->gambar && Storage::disk('public')->exists($campaign->gambar)) {
            Storage::disk('public')->delete($campaign->gambar);
        }

        $campaign->delete();

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Data campaign berhasil dihapus.');
    }

    public function exportPdf()
    {
        $campaigns = Campaign::latest()->get();
        $summary = [
            'totalCampaign' => $campaigns->count(),
            'totalPlatform' => $campaigns->pluck('platform')->unique()->count(),
            'totalBiaya' => $campaigns->sum('biaya'),
            'rataBiaya' => $campaigns->count() > 0 ? $campaigns->sum('biaya') / $campaigns->count() : 0,
        ];

        $pdf = Pdf::loadView('admin.campaigns.pdf', compact('campaigns', 'summary'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-campaign-iklan.pdf');
    }

    private function validationMessages(): array
    {
        return [
            'id_campaign.required' => 'ID Campaign wajib diisi.',
            'id_campaign.unique' => 'ID Campaign sudah digunakan.',
            'id_campaign.max' => 'ID Campaign maksimal 20 karakter.',
            'gambar.required' => 'Gambar wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max' => 'Nama produk maksimal 100 karakter.',
            'platform.required' => 'Platform wajib dipilih.',
            'durasi.required' => 'Durasi wajib diisi.',
            'biaya.required' => 'Biaya wajib diisi.',
            'biaya.numeric' => 'Biaya harus berupa angka.',
            'biaya.min' => 'Biaya tidak boleh kurang dari 0.',
        ];
    }
}
