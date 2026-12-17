<div class="field">
    <label for="status">Status</label>
    <select name="status" id="status">
        <option value="rencana" @selected(old('status', $negara->status ?? 'rencana') === 'rencana')>Rencana — belum dikunjungi</option>
        <option value="dikunjungi" @selected(old('status', $negara->status ?? '') === 'dikunjungi')>Sudah dikunjungi</option>
    </select>
</div>
<div class="field">
    <label for="catatan">Catatan</label>
    <textarea name="catatan" id="catatan" placeholder="Catatan pribadi tentang negara ini, misalnya tempat yang mau didatangi.">{{ old('catatan', $negara->catatan ?? '') }}</textarea>
</div>
<div class="field">
    <label for="foto">Foto</label>
    <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
    <span class="hint">Opsional. Format JPG atau PNG, maksimal 2 MB. Foto lama akan dihapus saat diganti.</span>
    @if (isset($negara) && $negara->foto)
        <img src="{{ asset('storage/' . $negara->foto) }}" alt="Foto {{ $negara->nama }}" class="preview-photo">
    @endif
</div>
