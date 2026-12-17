<div class="field">
    <label for="nama_daftar">Nama Daftar</label>
    <input type="text" id="nama_daftar" name="nama_daftar" value="{{ old('nama_daftar', $daftar->nama_daftar ?? '') }}" placeholder="contoh: Jelajah Asia Timur">
</div>
<div class="field">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" placeholder="Opsional — tujuan atau rencana singkat daftar ini.">{{ old('deskripsi', $daftar->deskripsi ?? '') }}</textarea>
</div>
