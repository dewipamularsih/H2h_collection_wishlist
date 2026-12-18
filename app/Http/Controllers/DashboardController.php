<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Member;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $spend = 'COALESCE(price, 0) * qty';

        $byCategory = Item::owned()
            ->selectRaw("category, SUM(qty) as qty, SUM({$spend}) as total")
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        // Pengeluaran 6 bulan terakhir
        $from = now()->startOfMonth()->subMonths(5);
        $perMonth = Item::owned()
            ->whereNotNull('purchased_at')
            ->where('purchased_at', '>=', $from)
            ->get(['purchased_at', 'price', 'qty'])
            ->groupBy(fn ($i) => $i->purchased_at->format('Y-m'))
            ->map(fn ($g) => $g->sum(fn ($i) => ($i->price ?? 0) * $i->qty));

        $months = [];
        for ($i = 0; $i < 6; $i++) {
            $d = $from->copy()->addMonths($i);
            $months[] = ['label' => $d->translatedFormat('M y'), 'total' => (int) ($perMonth[$d->format('Y-m')] ?? 0)];
        }

        $members = Member::query()
            ->withSum(['items as owned_qty' => fn ($q) => $q->where('category', 'photocard')->where('status', 'owned')], 'qty')
            ->withCount(['items as wish_count' => fn ($q) => $q->where('category', 'photocard')->where('status', 'wishlist')])
            ->orderBy('id')
            ->get();

        return view('dashboard', [
            'pcOwned' => (int) ($byCategory['photocard']->qty ?? 0),
            'albumOwned' => (int) ($byCategory['album']->qty ?? 0),
            'wishCount' => Item::wishlist()->count(),
            'totalSpent' => (int) Item::owned()->sum(DB::raw($spend)),
            'wishBudget' => (int) Item::wishlist()->sum(DB::raw('COALESCE(target_price, 0) * qty')),
            'byCategory' => $byCategory,
            'months' => $months,
            'members' => $members,
            'recent' => Item::with(['member', 'album'])->latest('id')->limit(6)->get(),
            'tradeCount' => (int) Item::owned()->where('for_trade', true)->sum('qty'),
        ]);
    }
}
