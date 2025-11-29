@extends('layouts.app')

@section('title', 'User Profile')

@section('content')

<h1>{{ $user->name }}'s Profile</h1>

{{-- A success alert --}}
<x-alert type="success" message="User loaded successfully!">
    Additional info here...
</x-alert>

{{-- Dynamic component --}}
@php
    $componentType = $user->active ? 'alert' : 'button';
@endphp

<x-dynamic-component :component="$componentType" type="info">
    {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
</x-dynamic-component>

{{-- Card with named slots --}}
<x-card>
    <x-slot name="header">User Profile Card</x-slot>

    <p>Email: {{ $user->email }}</p>

    {{-- Conditional directives --}}
    @if($user->active)
        <p>Status: <strong>Active</strong></p>
    @endif

    @unless($user->active)
        <p>Status: <strong>Inactive — Please contact admin.</strong></p>
    @endunless

    @isset($user->bio)
        <p>Bio: {{ $user->bio }}</p>
    @endisset

    @empty($user->bio)
        <p>No bio available.</p>
    @endempty

    <x-slot name="footer">
        <button>Close</button>
    </x-slot>
</x-card>

@endsection
