<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Item;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = $this->filtered($request)
            ->with(['member', 'album'])
            ->latest('id')
            ->paginate(24)
            ->withQueryString();

        return view('items.index', [
            'items' => $items,
            'members' => Member::orderBy('id')->get(),
            'albums' => Album::orderByDesc('release_date')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('items.create', $this->formData(new Item([
            'status' => $request->query('status') === 'wishlist' ? 'wishlist' : 'owned',
            'category' => array_key_exists($request->query('category'), Item::CATEGORIES) ? $request->query('category') : 'photocard',
            'album_id' => $request->query('album'),
            'qty' => 1,
            'purchased_at' => now(),
        ])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);

        return redirect()->route('items.index', ['status' => $data['status']])->with('success', 'Item tersimpan.');
    }

    public function edit(Item $item)
    {
        return view('items.edit', $this->formData($item));
    }

    public function update(Request $request, Item $item)
    {
        $data = $this->validated($request);

        if ($request->boolean('remove_image') && $item->image_path) {
            Storage::disk('public')->delete($item->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('items.index', ['status' => $item->status])->with('success', 'Item diperbarui.');
    }

    public function destroy(Item $item)
    {
        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return back()->with('success', 'Item dihapus.');
    }

    /** Wishlist -> sudah punya */
    public function own(Request $request, Item $item)
    {
        $data = $request->validate([
            'price' => ['nullable', 'integer', 'min:0'],
            'purchased_at' => ['nullable', 'date'],
        ]);

        $item->update([
            'status' => 'owned',
            'price' => $data['price'] ?? $item->target_price,
            'purchased_at' => $data['purchased_at'] ?? now(),
        ]);

        return back()->with('success', $item->display_title.' dipindah ke koleksi.');
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request)->with(['member', 'album'])->orderBy('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Status', 'Kategori', 'Judul', 'Member', 'Album', 'Versi', 'Tipe', 'Jumlah', 'Harga/pcs', 'Total', 'Target harga', 'Tanggal beli', 'Sumber', 'Kondisi', 'Trade', 'Catatan']);

            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $i) {
                    fputcsv($out, [
                        $i->status, Item::CATEGORIES[$i->category] ?? $i->category, $i->display_title,
                        $i->member?->name, $i->album?->title, $i->version, $i->card_type, $i->qty,
                        $i->price, $i->total, $i->target_price, $i->purchased_at?->format('Y-m-d'),
                        $i->source, $i->condition, $i->for_trade ? 'ya' : '', $i->notes,
                    ]);
                }
            });

            fclose($out);
        }, 'koleksi-h2h-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request)
    {
        return Item::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('member'), fn ($q) => $q->where('member_id', $request->member))
            ->when($request->filled('album'), fn ($q) => $q->where('album_id', $request->album))
            ->when($request->boolean('trade'), fn ($q) => $q->where('for_trade', true))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = $request->string('q');
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('version', 'like', "%{$s}%")
                    ->orWhere('source', 'like', "%{$s}%"));
            });
    }

    private function formData(Item $item): array
    {
        return [
            'item' => $item,
            'members' => Member::orderBy('id')->get(),
            'albums' => Album::orderByDesc('release_date')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Item::CATEGORIES))],
            'status' => ['required', Rule::in(['owned', 'wishlist'])],
            'member_id' => ['nullable', 'exists:members,id'],
            'album_id' => ['nullable', 'exists:albums,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'version' => ['nullable', 'string', 'max:100'],
            'card_type' => ['nullable', 'string', 'max:30'],
            'qty' => ['required', 'integer', 'min:1', 'max:9999'],
            'price' => ['nullable', 'integer', 'min:0'],
            'target_price' => ['nullable', 'integer', 'min:0'],
            'purchased_at' => ['nullable', 'date'],
            'source' => ['nullable', 'string', 'max:100'],
            'condition' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($data['image']);
        $data['for_trade'] = $request->boolean('for_trade');

        if ($data['category'] !== 'photocard') {
            $data['card_type'] = null;
        }

        return $data;
    }
}
