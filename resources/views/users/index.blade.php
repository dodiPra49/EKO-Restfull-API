@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold">Data User</h1>
    <a href="{{ route('users.create') }}" class="rounded-lg bg-indigo-600 text-white px-4 py-2 text-sm font-medium hover:bg-indigo-700">
      + Tambah User
    </a>
  </div>

  <form method="GET" action="{{ route('users.index') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-6 grid gap-3 sm:grid-cols-3">
    <input name="username" type="text" placeholder="Cari username..." value="{{ $filters['username'] ?? '' }}"
      class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
    <input name="name" type="text" placeholder="Cari nama..." value="{{ $filters['name'] ?? '' }}"
      class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
    <div class="flex gap-2">
      <button type="submit" class="rounded-lg bg-slate-800 text-white px-4 py-2 text-sm">Cari</button>
      <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700">Reset</a>
    </div>
  </form>

  <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-slate-600">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">Username</th>
          <th class="px-4 py-3">Nama</th>
          <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $user)
          <tr class="border-t border-slate-100 hover:bg-slate-50">
            <td class="px-4 py-3">{{ $user['id'] }}</td>
            <td class="px-4 py-3 font-medium">{{ $user['username'] }}</td>
            <td class="px-4 py-3">{{ $user['name'] }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a href="{{ route('users.show', $user['id']) }}" class="text-indigo-600 hover:underline">Detail</a>
              <a href="{{ route('users.edit', $user['id']) }}" class="text-amber-600 hover:underline">Edit</a>
              <form action="{{ route('users.destroy', $user['id']) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada data user.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection