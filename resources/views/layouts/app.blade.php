<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'User Management') — {{ config('app.name') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen">
  <nav class="bg-white border-b border-slate-200 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
      <a href="{{ route('users.index') }}" class="text-lg font-semibold text-indigo-700">RESTful User CRUD</a>
      <div class="flex items-center gap-3 text-sm">
        @if(session('auth_user'))
          <span class="text-slate-600 hidden sm:inline">
            {{ session('auth_user.name') }} ({{ session('auth_user.username') }})
          </span>
          <a href="{{ route('profile') }}" class="text-indigo-600 hover:underline">Profil Saya</a>
          <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="text-red-600 hover:underline">Logout</button>
          </form>
        @endif
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto px-4 py-8">
    @if(session('success'))
      <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>