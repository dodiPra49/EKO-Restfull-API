<div>
  <label for="username" class="block text-sm font-medium mb-1">Username</label>
  <input id="username" name="username" type="text" value="{{ old('username', $user['username'] ?? '') }}" required
    class="w-full rounded-lg border border-slate-300 px-3 py-2">
</div>
<div>
  <label for="name" class="block text-sm font-medium mb-1">Nama</label>
  <input id="name" name="name" type="text" value="{{ old('name', $user['name'] ?? '') }}" required
    class="w-full rounded-lg border border-slate-300 px-3 py-2">
</div>
@if($showPassword ?? false)
  <div>
    <label for="password" class="block text-sm font-medium mb-1">Password</label>
    <input id="password" name="password" type="password" @if($requirePassword ?? false) required @endif
      class="w-full rounded-lg border border-slate-300 px-3 py-2">
    @if(!($requirePassword ?? false))
      <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
    @endif
  </div>
@endif