@props(['user', 'model', 'ability'])

@if($user && $user->can($ability, $model))
    {{ $slot }}
@endif

