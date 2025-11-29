<style>
    .profile-link {
        color: #D4AF37; 
        text-decoration: none; 
        transition: color 0.2s ease-in-out; 
        padding: 2px 10px;
        border-radius: 4px;
    }

    .profile-link:hover {
        color: #FFFFFF;
        background-color: #FFE761;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<div style="border-bottom: 1px solid #ddd; padding: 8px 0;">
    <strong>{{ $user->name }}</strong> — {{ $user->email }}

    @isset($user->bio)
        <p>Has bio</p>
    @endisset

    @empty($user->bio)
        <p>No bio yet</p>
    @endempty

    <a href="{{ route('users.show', $user->id) }}" class="profile-link">View Profile</a>
</div>
