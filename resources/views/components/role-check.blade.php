@props(['role' => 'utilisateur'])

@php
    $user = auth()->user();
    $can = false;

    if ($role === 'utilisateur' && $user) {
        $can = true;
    } elseif ($role === 'arrangeur' && $user && ($user->isArrangeur() || $user->isAdmin())) {
        $can = true;
    } elseif ($role === 'administrateur' && $user && $user->isAdmin()) {
        $can = true;
    }
@endphp

@if($can)
    {{ $slot }}
@endif

