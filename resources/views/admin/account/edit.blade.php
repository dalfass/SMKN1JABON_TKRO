@extends('admin.layout')

@section('title', 'Ubah Password')

@section('content')

    <div class="admin-form-card" style="max-width:480px;">
        <form method="POST" action="{{ route('admin.account.update') }}">
            @csrf
            @method('PUT')

            @include('partials.password-field', ['name' => 'current_password', 'id' => 'currentPassword', 'label' => 'Password Saat Ini'])

            @include('partials.password-field', ['name' => 'password', 'id' => 'newPassword', 'label' => 'Password Baru', 'minlength' => 8])
            <p class="admin-hint" style="margin-top:-8px;">Minimal 8 karakter, harus ada huruf besar, huruf kecil, dan angka.</p>

            @include('partials.password-field', ['name' => 'password_confirmation', 'id' => 'newPasswordConfirmation', 'label' => 'Konfirmasi Password Baru', 'minlength' => 8])

            <button type="submit" class="btn btn-accent" style="margin-top:12px;">Simpan Password Baru</button>
        </form>
    </div>

@endsection
