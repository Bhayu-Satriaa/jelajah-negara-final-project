<div class="field">
    <label for="negara_id">Negara</label>
    <select name="negara_id" id="negara_id">
        <option value="">-- Pilih Negara --</option>
        @foreach ($negaras as $n)
            <option value="{{ $n->id }}" @selected($n->id == old('negara_id', $kunjungan->negara_id ?? null))>
                {{ $n->nama }} — {{ $n->daftar->nama_daftar }}
            </option>
        @endforeach
    </select>
</div>
<div class="field">
    <label for="tanggal">Tanggal Kunjungan</label>
    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', isset($kunjungan) ? $kunjungan->tanggal : '') }}">
</div>
<div class="field">
    <label for="rating">Rating</label>
    <select name="rating" id="rating">
        @for ($i = 1; $i <= 5; $i++)
            <option value="{{ $i }}" @selected($i == old('rating', $kunjungan->rating ?? 5))>{{ $i }} / 5</option>
        @endfor
    </select>
</div>
<div class="field">
    <label for="catatan">Catatan</label>
    <textarea name="catatan" id="catatan" placeholder="Cerita singkat tentang kunjungan ini.">{{ old('catatan', $kunjungan->catatan ?? '') }}</textarea>
</div>
