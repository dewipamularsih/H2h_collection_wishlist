@php
    $in = 'w-full rounded-xl border border-slate-300 px-3 py-2 text-sm';
    $lbl = 'text-xs text-slate-500';
@endphp

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="{{ $lbl }}">Status</label>
        <select name="status" class="{{ $in }}">
            <option value="owned" @selected(old('status', $item->status) === 'owned')>Sudah punya</option>
            <option value="wishlist" @selected(old('status', $item->status) === 'wishlist')>Wishlist</option>
        </select>
    </div>
    <div>
        <label class="{{ $lbl }}">Kategori</label>
        <select name="category" class="{{ $in }}">
            @foreach (\App\Models\Item::CATEGORIES as $k => $l)
                <option value="{{ $k }}" @selected(old('category', $item->category) === $k)>{{ $l }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="{{ $lbl }}">Member (untuk photocard)</label>
        <select name="member_id" class="{{ $in }}">
            <option value="">-</option>
            @foreach ($members as $m)
                <option value="{{ $m->id }}" @selected(old('member_id', $item->member_id) == $m->id)>{{ $m->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="{{ $lbl }}">Album</label>
        <select name="album_id" class="{{ $in }}">
            <option value="">-</option>
            @foreach ($albums as $a)
                <option value="{{ $a->id }}" @selected(old('album_id', $item->album_id) == $a->id)>{{ $a->title }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="{{ $lbl }}">Versi (mis. Photobook ver., Digipack, Jewel case)</label>
        <input name="version" value="{{ old('version', $item->version) }}" class="{{ $in }}">
    </div>
    <div>
        <label class="{{ $lbl }}">Tipe photocard</label>
        <select name="card_type" class="{{ $in }}">
            <option value="">-</option>
            @foreach (\App\Models\Item::CARD_TYPES as $t)
                <option value="{{ $t }}" @selected(old('card_type', $item->card_type) === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label class="{{ $lbl }}">Judul (opsional, kosongkan agar dibuat otomatis dari member + album + versi)</label>
        <input name="title" value="{{ old('title', $item->title) }}" class="{{ $in }}">
    </div>

    <div>
        <label class="{{ $lbl }}">Jumlah</label>
        <input type="number" min="1" name="qty" value="{{ old('qty', $item->qty ?? 1) }}" required class="{{ $in }}">
    </div>
    <div>
        <label class="{{ $lbl }}">Harga beli per pcs (Rp)</label>
        <input type="number" min="0" name="price" value="{{ old('price', $item->price) }}" class="{{ $in }}">
    </div>
    <div>
        <label class="{{ $lbl }}">Target harga wishlist per pcs (Rp)</label>
        <input type="number" min="0" name="target_price" value="{{ old('target_price', $item->target_price) }}" class="{{ $in }}">
    </div>
    <div>
        <label class="{{ $lbl }}">Tanggal beli</label>
        <input type="date" name="purchased_at" value="{{ old('purchased_at', $item->purchased_at?->toDateString()) }}" class="{{ $in }}">
    </div>

    <div>
        <label class="{{ $lbl }}">Beli dari (toko / seller / event)</label>
        <input name="source" value="{{ old('source', $item->source) }}" class="{{ $in }}">
    </div>
    <div>
        <label class="{{ $lbl }}">Kondisi</label>
        <input name="condition" list="kondisi" value="{{ old('condition', $item->condition) }}" class="{{ $in }}">
        <datalist id="kondisi"><option value="Mint"><option value="Near mint"><option value="Bekas, baik"><option value="Ada cacat"></datalist>
    </div>

    <div class="sm:col-span-2">
        <label class="{{ $lbl }}">Catatan</label>
        <textarea name="notes" rows="3" class="{{ $in }}">{{ old('notes', $item->notes) }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="{{ $lbl }}">Foto (maks 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="{{ $in }}">
        @if ($item->image_url)
            <div class="mt-2 flex items-center gap-3 text-xs">
                <img src="{{ $item->image_url }}" class="h-20 rounded" alt="">
                <label class="flex items-center gap-2"><input type="checkbox" name="remove_image" value="1"> Hapus foto</label>
            </div>
        @endif
    </div>

    <label class="sm:col-span-2 flex items-center gap-2 text-sm">
        <input type="checkbox" name="for_trade" value="1" @checked(old('for_trade', $item->for_trade))> Tersedia untuk trade (duplikat)
    </label>
</div>

<div class="mt-6 flex gap-2">
    <button class="px-6 py-2 rounded-full bg-pink-500 text-white text-sm hover:bg-pink-600">Simpan</button>
    <a href="{{ url()->previous() }}" class="px-6 py-2 rounded-full bg-slate-100 text-sm hover:bg-slate-200">Batal</a>
</div>
