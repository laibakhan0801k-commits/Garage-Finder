<!DOCTYPE html>
<html>
<head>
    <title>Garage Finder</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2 class="logo"> Garage Finder</h2>

<form method="GET" action="{{ route('garages.index') }}" class="search-form-wrapper">

    <div class="search-form">
        <input type="text" name="search" placeholder="Search garages">
        <button type="submit">Search</button>
    </div>

   
</form>


        <!-- Auth Buttons -->
        <div class="auth-buttons">
            @auth
                <a href="{{ route('profile') }}" class="profile-btn">Profile</a>
            @else
                <a href="{{ route('login') }}" class="profile-btn">Login</a>
                <a href="{{ route('register') }}" class="profile-btn outline">Register</a>
            @endauth
        </div>
    </div>
</div>

<!-- GARAGE LIST -->
<div class="garage-grid">

    @forelse($garages as $garage)
        <div class="garage-card">

    @if($garage->image)
    <img src="{{ asset($garage->image) }}" alt="Garage">
@else
    <img src="https://via.placeholder.com/400x200?text=Garage">
@endif


            <div class="garage-body">
                <h3>{{ $garage->name }}</h3>
                <p class="location">📍 {{ $garage->location }}</p>
                <p class="desc">{{ Str::limit($garage->description, 80) }}</p>

                <!-- LINKED TO services/show -->
<a href="{{ route('services.show', $garage->id) }}" class="view-btn">
    View Garage
</a>

            </div>

        </div>
    @empty
        <p class="empty">No garages available</p>
    @endforelse

</div>

</body>
</html>
