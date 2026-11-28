@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
  <div class="mb-6">
    <a href="{{ route('users.show', $user['id']) }}" class="text-sm text-indigo-600 hover:underline">← Kembali</a>
    <h1 class="text-2xl font-bold mt-2">Edit User #{{ $user['id'] }}</h1>
  </div>

  <form method="POST" action="{{ route('users.update', $user['id']) }}" class="bg-white border border-slate-200 rounded-xl p-6 max-w-lg space-y-4">
    @csrf
    @method('PUT')
    @include('users._form', ['user' => $user, 'showPassword' => true, 'requirePassword' => false])
    <button type="submit" class="rounded-lg bg-indigo-600 text-white px-4 py-2 font-medium hover:bg-indigo-700">Perbarui</button>
  </form>
@endsection