<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\RestApiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
  public function __construct(private RestApiClient $api)
  {
  }

  public function index(Request $request): View|RedirectResponse
  {
    $query = array_filter([
      'username' => $request->input('username'),
      'name' => $request->input('name'),
      'page' => $request->input('page', 1),
      'size' => 10,
    ], fn ($value) => $value !== null && $value !== '');

    $result = $this->api->searchUsers($query);

    if (!$result['ok']) {
      return redirect()->route('login')->with('error', 'Sesi habis. Silakan login lagi.');
    }

    return view('users.index', [
      'users' => $result['body']['data'] ?? [],
      'filters' => $request->only(['username', 'name']),
    ]);
  }

  public function create(): View
  {
    return view('users.create');
  }

  public function store(Request $request): RedirectResponse
  {
    $data = $request->validate([
      'username' => ['required', 'string', 'max:100'],
      'password' => ['required', 'string', 'max:100'],
      'name' => ['required', 'string', 'max:100'],
    ]);

    $result = $this->api->register($data);

    if (!$result['ok']) {
      return back()
        ->withInput($request->except('password'))
        ->withErrors($this->mapErrors($result['errors']));
    }

    return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
  }

  public function show(int $id): View|RedirectResponse
  {
    $result = $this->api->getUser($id);

    if (!$result['ok']) {
      return redirect()->route('users.index')->with('error', 'User tidak ditemukan.');
    }

    return view('users.show', [
      'user' => $result['body']['data'] ?? [],
    ]);
  }

  public function edit(int $id): View|RedirectResponse
  {
    $result = $this->api->getUser($id);

    if (!$result['ok']) {
      return redirect()->route('users.index')->with('error', 'User tidak ditemukan.');
    }

    return view('users.edit', [
      'user' => $result['body']['data'] ?? [],
    ]);
  }

  public function update(Request $request, int $id): RedirectResponse
  {
    $data = $request->validate([
      'username' => ['nullable', 'string', 'max:100'],
      'name' => ['nullable', 'string', 'max:100'],
      'password' => ['nullable', 'string', 'max:100'],
    ]);

    $payload = array_filter($data, fn ($value) => $value !== null && $value !== '');

    $result = $this->api->updateUser($id, $payload);

    if (!$result['ok']) {
      return back()
        ->withInput($request->except('password'))
        ->withErrors($this->mapErrors($result['errors']));
    }

    $updated = $result['body']['data'] ?? [];
    if ((int) session('auth_user.id') === $id) {
      session(['auth_user' => [
        'id' => $updated['id'] ?? $id,
        'username' => $updated['username'] ?? session('auth_user.username'),
        'name' => $updated['name'] ?? session('auth_user.name'),
      ]]);
    }

    return redirect()->route('users.show', $id)->with('success', 'User berhasil diperbarui.');
  }

  public function destroy(int $id): RedirectResponse
  {
    $result = $this->api->deleteUser($id);

    if (!$result['ok']) {
      return back()->with('error', $this->firstError($result['errors']));
    }

    if ((int) session('auth_user.id') === $id) {
      session()->forget(['api_token', 'auth_user']);

      return redirect()->route('login')->with('success', 'Akun Anda telah dihapus.');
    }

    return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
  }

  public function profile(): View|RedirectResponse
  {
    $result = $this->api->getCurrentUser();

    if (!$result['ok']) {
      return redirect()->route('login')->with('error', 'Sesi habis. Silakan login lagi.');
    }

    return view('users.profile', [
      'user' => $result['body']['data'] ?? [],
    ]);
  }

  public function updateProfile(Request $request): RedirectResponse
  {
    $data = $request->validate([
      'name' => ['nullable', 'string', 'max:100'],
      'password' => ['nullable', 'string', 'max:100'],
    ]);

    $payload = array_filter($data, fn ($value) => $value !== null && $value !== '');

    $result = $this->api->updateCurrentUser($payload);

    if (!$result['ok']) {
      return back()->withErrors($this->mapErrors($result['errors']));
    }

    $updated = $result['body']['data'] ?? [];
    session(['auth_user' => [
      'id' => $updated['id'] ?? session('auth_user.id'),
      'username' => $updated['username'] ?? session('auth_user.username'),
      'name' => $updated['name'] ?? session('auth_user.name'),
    ]]);

    return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui.');
  }

  /**
   * @return array<string, array<int, string>>
   */
  private function mapErrors(?array $errors): array
  {
    if (!$errors) {
      return ['name' => ['Permintaan gagal.']];
    }

    $mapped = [];
    foreach ($errors as $field => $messages) {
      $mapped[$field] = is_array($messages) ? $messages : [$messages];
    }

    return $mapped;
  }

  private function firstError(?array $errors): string
  {
    if (!$errors) {
      return 'Operasi gagal.';
    }

    foreach ($errors as $messages) {
      if (is_array($messages) && isset($messages[0])) {
        return $messages[0];
      }
    }

    return 'Operasi gagal.';
  }
}