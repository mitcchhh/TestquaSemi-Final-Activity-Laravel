@extends('layouts.app')

@section('title', 'User List')

@section('content')
<style>
    body{
        background-color: #FFF394;
    }
</style>
<h1 style="color: #D4AF37">User List</h1>

{{-- Count Users --}}
<p><strong>Total Users:</strong> {{ count($users) }}</p>

{{-- Loop with @each --}}
@each('partials.user-row', $users, 'user', 'partials.no-users')

{{-- Anonymous button component --}}
<x-button class="btn-lg">Add New User</x-button>

{{-- Push scripts --}}
@push('scripts')
<script>
    console.log("Users index page loaded.");
</script>
@endpush

@endsection
