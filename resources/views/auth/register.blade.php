<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register — {{ config('app.name') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4">
  <div class="w-full max-w-md bg-white rounded-xl shadow-md border border-slate-200 p-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Registrasi</h1>
    <p class="text-sm text-slate-600 mb-4">Memanggil API <code class="bg-slate-100 px-1 rounded">POST /api/users</code></p>
    <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-6">
      Gunakan alamat <strong>{{ url('/') }}</strong> (Docker: <code>http://localhost:8081</code>). Jangan buka hanya <code>http://localhost</code> tanpa port.
    </p>

    <form method="POST" action="{{ route('register', [], false) }}" class="space-y-4">
      @csrf
      <div>
        <label for="username" class="block text-sm font-medium mb-1">Username</label>
        <input id="username" name="username" type="text" value="{{ old('username') }}" required
          class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label for="name" class="block text-sm font-medium mb-1">Nama</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required
          class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label for="password" class="block text-sm font-medium mb-1">Password</label>
        <input id="password" name="password" type="password" required
          class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <button type="submit" class="w-full rounded-lg bg-indigo-600 text-white py-2 font-medium hover:bg-indigo-700">
        Daftar
      </button>
    </form>

    <p class="mt-6 text-sm text-slate-600 text-center">
      Sudah punya akun?
      <a href="{{ route('login', [], false) }}" class="text-indigo-600 hover:underline">Login</a>
    </p>
  </div>
</body>
</html>