{{--
    Partial input password dengan tombol ikon mata untuk tampil/sembunyikan.
    Parameter yang diterima:
    - name       (wajib) : atribut name input
    - id         (wajib) : id unik untuk input ini di halaman (dipakai tombol toggle)
    - label      (wajib) : teks label
    - minlength  (opsional) : atribut minlength
    - autofocus  (opsional) : true untuk menambahkan atribut autofocus
--}}
<label class="admin-label">{{ $label }}</label>
<div class="password-field">
    <input
        type="password"
        name="{{ $name }}"
        id="{{ $id }}"
        class="admin-input"
        required
        @if(!empty($minlength)) minlength="{{ $minlength }}" @endif
        @if(!empty($autofocus)) autofocus @endif
    >
    <button type="button" class="password-toggle" data-target="{{ $id }}" aria-label="Tampilkan password">
        <svg class="icon-eye" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-eye-off" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.06M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
    </button>
</div>
