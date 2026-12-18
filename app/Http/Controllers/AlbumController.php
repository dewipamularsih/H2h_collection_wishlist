<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Item;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::query()
            ->withSum(['items as owned_qty' => fn ($q) => $q->where('status', 'owned')], 'qty')
            ->withCount(['items as wish_count' => fn ($q) => $q->where('status', 'wishlist')])
            ->orderByDesc('release_date')
            ->get();

        return view('albums.index', compact('albums'));
    }

    public function store(Request $request)
    {
        Album::create($this->validated($request));

        return back()->with('success', 'Album ditambahkan.');
    }

    public function show(Album $album)
    {
        $items = $album->items()->with('member')->orderBy('member_id')->get();

        return view('albums.show', [
            'album' => $album,
            'items' => $items,
            'members' => Member::orderBy('id')->get(),
        ]);
    }

    public function edit(Album $album)
    {
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $album->update($this->validated($request));

        return redirect()->route('albums.show', $album)->with('success', 'Album diperbarui.');
    }

    public function destroy(Album $album)
    {
        $album->delete(); // item tetap ada, album_id jadi kosong

        return redirect()->route('albums.index')->with('success', 'Album dihapus.');
    }

    /** Buat wishlist 1 photocard per member untuk satu versi album. */
    public function checklist(Request $request, Album $album)
    {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:100'],
            'card_type' => ['required', 'string', 'max:30'],
        ]);

        $created = 0;

        foreach (Member::all() as $member) {
            $item = Item::firstOrCreate(
                [
                    'category' => 'photocard',
                    'album_id' => $album->id,
                    'member_id' => $member->id,
                    'version' => $data['version'],
                    'card_type' => $data['card_type'],
                ],
                ['status' => 'wishlist', 'qty' => 1]
            );

            $created += $item->wasRecentlyCreated ? 1 : 0;
        }

        return back()->with('success', "{$created} photocard ditambahkan ke wishlist.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(Album::TYPES)],
            'release_date' => ['nullable', 'date'],
        ]);
    }
}
