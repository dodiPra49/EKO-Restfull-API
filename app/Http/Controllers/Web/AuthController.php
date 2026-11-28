<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\RestApiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
  public function __construct(private RestApiClient $api)
  {
  }

  public function showLogin(): View
  {
    return view('auth.login');
  }

  public function login(Request $request): RedirectResponse
  {
    $credentials = $request->validate([
      'username' => ['required', 'string', 'max:100'],
      'password' => ['required', 'string', 'max:100'],
    ]);

    $result = $this->api->login($credentials);

    if (!$result['ok']) {
      return back()
        ->withInput($request->only('username'))
        ->with('error', $this->firstError($result['errors']));
    }

    $user = $result['body']['data'] ?? [];

    $request->session()->put('api_token', $user['token'] ?? null);
    $request->session()->put('auth_user', [
      'id' => $user['id'] ?? null,
      'username' => $user['username'] ?? null,
      'name' => $user['name'] ?? null,
    ]);

    return redirect()->route('users.index')->with('success', 'Login berhasil.');
  }

  public function showRegister(): View
  {
    return view('auth.register');
  }

  public function register(Request $request): RedirectResponse
  {
    $data = $request->validate([
      'username' => ['required', 'string', 'max:100'],
      'password' => ['required', 'string', 'max:100'],
      'name' => ['required', 'string', 'max:100'],
    ]);

    try {
      $result = $this->api->register($data);
    } catch (\Throwable $e) {
      report($e);

      return back()
        ->withInput($request->except('password'))
        ->with('error', 'Registrasi gagal: database tidak dapat dijangkau. Pastikan Docker/MySQL aktif dan konfigurasi .env benar.');
    }

    if (!$result['ok']) {
      $message = $this->firstError($result['errors']);

      if ($result['status'] >= 500) {
        $message = 'Server gagal memproses registrasi. Periksa koneksi database (DB_HOST/DB_PORT di .env).';
      }

      return back()
        ->withInput($request->except('password'))
        ->withErrors($this->mapErrors($result['errors']))
        ->with('error', $message);
    }

    return redirect()
      ->to(route('login', [], false))
      ->with('success', 'Registrasi berhasil. Silakan login.');
  }

  public function logout(Request $request): RedirectResponse
  {
    $this->api->logout();

    $request->session()->forget(['api_token', 'auth_user']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')->with('success', 'Anda telah logout.');
  }

  private function firstError(?array $errors): string
  {
    if (!$errors) {
      return 'Login gagal.';
    }

    foreach ($errors as $messages) {
      if (is_array($messages) && isset($messages[0])) {
        return $messages[0];
      }
    }

    return 'Login gagal.';
  }

  /**
   * @return array<string, array<int, string>>
   */
  private function mapErrors(?array $errors): array
  {
    if (!$errors) {
      return ['username' => ['Registrasi gagal.']];
    }

    $mapped = [];
    foreach ($errors as $field => $messages) {
      $mapped[$field] = is_array($messages) ? $messages : [$messages];
    }

    return $mapped;
  }
}