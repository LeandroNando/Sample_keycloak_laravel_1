<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

$realm = env('KEYCLOAK_REALM');
$clientId = env('KEYCLOAK_CLIENT_ID');
$clientSecret = env('KEYCLOAK_CLIENT_SECRET');
$redirectUri = env('KEYCLOAK_REDIRECT_URI');
$logoutRedirect = urlencode(env('APP_URL')); // volta para welcome após logout

// Rota welcome
Route::get('/', function () {
    return view('welcome');
});

// Redireciona para login Keycloak
Route::get('/login', function () use ($realm, $clientId, $redirectUri) {
    $keycloakUrl = "http://localhost:8080/realms/{$realm}/protocol/openid-connect/auth?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code&scope=openid";
    return redirect()->away($keycloakUrl);
})->name('login');

// Callback do Keycloak
Route::get('/login/callback', function () use ($realm, $clientId, $clientSecret, $redirectUri) {
    $code = request('code');
    if (!$code) {
        return redirect('/'); // Nenhum código → volta para welcome
    }

    // Troca code por token
    $response = Http::asForm()->post("http://localhost:8080/realms/{$realm}/protocol/openid-connect/token", [
        'grant_type' => 'authorization_code',
        'client_id' => $clientId,
        'client_secret' => $clientSecret,
        'code' => $code,
        'redirect_uri' => $redirectUri,
    ]);

    $tokenData = $response->json();
    session(['keycloak_token' => $tokenData]); // salva token na sessão

    return redirect('/home');
})->name('login.callback');

// Página protegida
Route::get('/home', function () {
    if (!session()->has('keycloak_token')) {
        return redirect('/login'); // não autenticado → redireciona para Keycloak
    }

    return view('home', ['token' => session('keycloak_token')]);
});

Route::get('/logout', function () use ($realm) {
    // Limpa sessão Laravel
    session()->forget('keycloak_token');

    // URL de logout do Keycloak com redirect para welcome
    $redirectUri = urlencode(env('APP_URL')); // http://localhost:8000
    $keycloakLogoutUrl = "http://localhost:8080/realms/{$realm}/protocol/openid-connect/logout?redirect_uri={$redirectUri}";

    // Retorna view que faz redirecionamento automático
    return redirect()->away($keycloakLogoutUrl);
});
