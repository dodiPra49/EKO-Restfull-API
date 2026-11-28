@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
  <h1 class="text-2xl font-bold mb-2">Profil Saya</h1>
  <p class="text-sm text-slate-600 mb-6">Menggunakan <code class="bg-slate-100 px-1 rounded">GET/PATCH /api/users/current</code></p>

  <form method="POST" action="{{ route('profile.update') }}" class="bg-white border border-slate-200 rounded-xl p-6 max-w-lg space-y-4">
    @csrf
    @method('PATCH')
    <div>
      <label class="block text-sm font-medium mb-1">Username</label>
      <input type="text" value="{{ $user['username'] ?? '' }}" disabled
        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-slate-500">
    </div>
    <div>
      <label for="name" class="block text-sm font-medium mb-1">Nama</label>
      <input id="name" name="name" type="text" value="{{ old('name', $user['name'] ?? '') }}"
        class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    <div>
      <label for="password" class="block text-sm font-medium mb-1">Password Baru</label>
      <input id="password" name="password" type="password"
        class="w-full rounded-lg border border-slate-300 px-3 py-2">
      <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
    </div>
    <button type="submit" class="rounded-lg bg-indigo-600 text-white px-4 py-2 font-medium hover:bg-indigo-700">Simpan Profil</button>
  </form>
@endsection