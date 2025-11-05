@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/resume.css') }}">

@section('title', $info->full_name ?? 'My Resume')

@section('content')

<div class="button-container">
    <!-- Edit Button -->
    <button class="btn" id="openLoginModal">Edit Resume</button>

    <!-- logout -->
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-logout">Logout</button>
    </form>
</div>

<!-- Floating Login Modal -->
<div id="loginModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <h3>Login to Edit</h3>
        <form id="loginForm">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Login</button>
            <button type="button" class="btn-secondary" id="closeModal">Cancel</button>
        </form>
        <p id="loginMessage" style="color: red; margin-top: 10px;"></p>
    </div>
</div>

<div class="resume-container">
    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="photo">
            @if(!empty($info->profile_image))
                <img src="{{ asset($info->profile_image) }}" alt="Profile Image"
                    style="width:150px; height:150px; border-radius:50%; object-fit:cover;">
            @else
                <img src="{{ asset('images/default_profile.png') }}" 
                    alt="Default Image" 
                    style="width:150px; height:150px; border-radius:50%; object-fit:cover;">
            @endif
        </div>

        <div class="contact">
            <p><strong>Email:</strong> {{ $info->email }}</p>
            <p><strong>Phone:</strong> {{ $info->phone }}</p>
            <p><strong>Address:</strong> {{ $info->address }}</p>
            <p><strong>Status:</strong> {{ $info->status }}</p>
            <p><strong>GitHub:</strong>
                @if($info->github)
                    <a href="{{ $info->github }}" target="_blank">{{ $info->github }}</a>
                @else
                    N/A
                @endif
            </p>
        </div>

        <div class="skills">
            <div class="section-title">SKILLS</div>
            @if(!empty($info->skills))
            <div class="section">
                <ul>
                    @foreach($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <div class="interests">
            <div class="section-title">INTERESTS</div>
            @if(!empty($info->interests))
            <div class="section">
                <ul>
                    @foreach($interests as $interest)
                        <li>{{ $interest }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="name-title">
            <h1>{{ $info->full_name }}</h1>
            <h2>{{ $info->title }}</h2>
        </div>

        <div class="summary">
            @if(!empty($info->experience))
            <div class="section">
                <h3>Experience</h3>
                <p>{{ $info->experience }}</p>
            </div>
            @endif
        </div>

        <div class="right-section">
            @if(!empty($info->education))
            <div class="section">
                <h3>Education</h3>
                <ul>
                    @foreach($education as $edu)
                        <li>{{ $edu }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('openLoginModal').addEventListener('click', () => {
    document.getElementById('loginModal').style.display = 'flex';
});

document.getElementById('closeModal').addEventListener('click', () => {
    document.getElementById('loginModal').style.display = 'none';
});

document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const response = await fetch("{{ route('login.modal') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value,
        },
        body: formData,
    });

    const result = await response.json();
    const msg = document.getElementById('loginMessage');

    if (result.success) {
        msg.style.color = "green";
        msg.textContent = "Login successful!";
        setTimeout(() => {
            document.getElementById('loginModal').style.display = 'none';
            window.location.href = "{{ route('edit.page') }}";
        }, 1000);
    } else {
        msg.style.color = "red";
        msg.textContent = result.message;
    }
});
</script>
@endsection
