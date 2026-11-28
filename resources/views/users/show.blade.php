@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
  <div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke daftar</a>
    <h1 class="text-2xl font-bold mt-2">Detail User</h1>
  </div>

  <div class="bg-white border border-slate-200 rounded-xl p-6 max-w-lg">
    <dl class="space-y-3 text-sm">
      <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
        <dt class="text-slate-500">ID</dt>
        <dd class="font-medium">{{ $user['id'] }}</dd>
      </div>
      <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
        <dt class="text-slate-500">Username</dt>
        <dd class="font-medium">{{ $user['username'] }}</dd>
      </div>
      <div class="flex justify-between gap-4">
        <dt class="text-slate-500">Nama</dt>
        <dd class="font-medium">{{ $user['name'] }}</dd>
      </div>
    </dl>

    <div class="mt-6 flex gap-3">
      <a href="{{ route('users.edit', $user['id']) }}" class="rounded-lg bg-amber-500 text-white px-4 py-2 text-sm hover:bg-amber-600">Edit</a>
      <form action="{{ route('users.destroy', $user['id']) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg bg-red-600 text-white px-4 py-2 text-sm hover:bg-red-700">Hapus</button>
      </form>
    </div>
  </div>
@endsection