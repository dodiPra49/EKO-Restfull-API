@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
  <div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali</a>
    <h1 class="text-2xl font-bold mt-2">Tambah User</h1>
  </div>

  <form method="POST" action="{{ route('users.store') }}" class="bg-white border border-slate-200 rounded-xl p-6 max-w-lg space-y-4">
    @csrf
  @include('users._form', ['user' => null, 'showPassword' => true, 'requirePassword' => true])
    <button type="submit" class="rounded-lg bg-indigo-600 text-white px-4 py-2 font-medium hover:bg-indigo-700">Simpan</button>
  </form>
@endsection