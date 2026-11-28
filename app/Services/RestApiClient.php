<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class RestApiClient
{
  private string $basePath = '/api';

  private function call(string $method, string $path, array $data = [], ?string $token = null): array
  {
    $token ??= session('api_token');

    $headers = [
      'HTTP_ACCEPT' => 'application/json',
    ];

    if ($token) {
      $headers['HTTP_AUTHORIZATION'] = $token;
    }

    $query = '';
    $body = $data;

    if ($method === 'GET' && !empty($data)) {
      $query = '?' . http_build_query($data);
      $body = [];
    }

    $request = Request::create(
      $this->basePath . $path . $query,
      $method,
      $body,
      [],
      [],
      $headers
    );

    $response = App::handle($request);
    $status = $response->getStatusCode();
    $json = json_decode($response->getContent(), true);

    if ($status >= 200 && $status < 300) {
      return [
        'ok' => true,
        'status' => $status,
        'body' => is_array($json) ? $json : null,
        'errors' => null,
      ];
    }

    return [
      'ok' => false,
      'status' => $status,
      'body' => is_array($json) ? $json : null,
      'errors' => is_array($json) && isset($json['errors']) ? $json['errors'] : [
        'message' => ['Terjadi kesalahan pada server.'],
      ],
    ];
  }

  public function register(array $data): array
  {
    return $this->call('POST', '/users', $data);
  }

  public function login(array $data): array
  {
    return $this->call('POST', '/users/login', $data);
  }

  public function logout(): array
  {
    return $this->call('DELETE', '/users/logout');
  }

  public function getCurrentUser(): array
  {
    return $this->call('GET', '/users/current');
  }

  public function updateCurrentUser(array $data): array
  {
    return $this->call('PATCH', '/users/current', $data);
  }

  public function searchUsers(array $query = []): array
  {
    return $this->call('GET', '/users', $query);
  }

  public function getUser(int $id): array
  {
    return $this->call('GET', "/users/{$id}");
  }

  public function updateUser(int $id, array $data): array
  {
    return $this->call('PUT', "/users/{$id}", $data);
  }

  public function deleteUser(int $id): array
  {
    return $this->call('DELETE', "/users/{$id}");
  }
}