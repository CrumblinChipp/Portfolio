@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/edit_page.css') }}">

@section('content')

<form method="POST" action="{{ route('edit.update') }}" enctype="multipart/form-data" class="edit-forms">
@csrf
@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
@endif
    <div class="edit-container">
            <!-- LEFT SIDEBAR -->
            <div class="sidebar">
                <!-- Profile Image Section -->
                <div class="profile-section">
                    <label for="profile_image" class="fw-bold d-block mb-2">Profile Image</label>
                    
                    @if(!empty($info->profile_image))
                        <img src="{{ asset($info->profile_image) }}" alt="Profile Image" class="profile-preview">
                    @else
                        <img src="{{ asset('default-avatar.png') }}" alt="No Image" class="profile-preview">
                    @endif

                    <div class="mt-2">
                        <input type="file" name="profile_image" id="profile_image" class="form-control-file">
                    </div>
                    <small class="text-muted d-block mt-1">Allowed: jpeg, png, jpg, gif (Max 2MB)</small>
                </div>

                <!-- Basic Info -->
                <label class="mt-3">Full Name</label>
                <input type="text" name="full_name" value="{{ old('full_name', $info->full_name) }}">

                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $info->email) }}">

                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $info->phone) }}">

                <label>Address</label>
                <textarea name="address">{{ old('address', $info->address) }}</textarea>

                <label>Status</label>
                <input type="text" name="status" value="{{ old('status', $info->status) }}">

                <label>GitHub</label>
                <input type="text" name="github" value="{{ old('github', $info->github) }}">
            </div>

            <!-- RIGHT MAIN CONTENT -->
            <div class="main-content">
                <h2>Edit Your Resume Information</h2>

                <!-- Title -->
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $info->title) }}">

                <!-- EXPERIENCE -->
                <label class="mt-3">Experience</label>
                <textarea name="experience" rows="5">{{ old('experience', $info->experience) }}</textarea>

                <!-- EDUCATION FIELDS -->
                <div class="mt-4">
                    <label>Education</label>
                    <div id="educationFields">
                        @if(!empty($info->education))
                            @foreach($education as $edu)
                                <div class="field-row">
                                    <input type="text" name="education[]" class="form-control" value="{{ $edu }}">
                                    <button type="button" class="remove-field-btn" title="Remove">X</button>
                                </div>
                            @endforeach
                        @else
                            <div class="field-row">
                                <input type="text" name="education[]" class="form-control" placeholder="Enter education detail">
                                <button type="button" class="remove-field-btn" title="Remove">X</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="addEducation" class="secondary-btn">+ Add Education</button>
                </div>

                <!-- SKILLS FIELDS -->
                <div class="mt-4">
                    <label>Skills</label>
                    <div id="skillFields">
                        @if(!empty($info->skills))
                            @foreach($skills as $skill)
                                <div class="field-row">
                                    <input type="text" name="skills[]" class="form-control" value="{{ $skill }}">
                                    <button type="button" class="remove-field-btn" title="Remove">X</button>
                                </div>
                            @endforeach
                        @else
                            <div class="field-row">
                                <input type="text" name="skills[]" class="form-control" placeholder="Enter skill">
                                <button type="button" class="remove-field-btn" title="Remove">X</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="addSkill" class="secondary-btn">+ Add Skill</button>
                </div>

                <!-- INTERESTS FIELDS -->
                <div class="mt-4">
                    <label>Interests</label>
                    <div id="interestFields">
                        @if(!empty($info->interests))
                            @foreach($interests as $interest)
                                <div class="field-row">
                                    <input type="text" name="interests[]" class="form-control" value="{{ $interest }}">
                                    <button type="button" class="remove-field-btn" title="Remove">X</button>
                                </div>
                            @endforeach
                        @else
                            <div class="field-row">
                                <input type="text" name="interests[]" class="form-control" placeholder="Enter interest">
                                <button type="button" class="remove-field-btn" title="Remove">X</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="addInterest" class="secondary-btn">+ Add Interest</button>
                </div>

                <button type="submit" class="btn-save">Save Changes</button>
            </div>
    </div>
</form>

<!-- JavaScript Section -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const addEducationBtn = document.getElementById('addEducation');
    const educationFields = document.getElementById('educationFields');

    const addSkillBtn = document.getElementById('addSkill');
    const skillFields = document.getElementById('skillFields');

    const addInterestBtn = document.getElementById('addInterest');
    const interestFields = document.getElementById('interestFields');

    // Add education input
    addEducationBtn.addEventListener('click', function () {
        const div = document.createElement('div');
        div.classList.add('field-row');
        div.innerHTML = `
            <input type="text" name="education[]" class="form-control" placeholder="Enter education detail">
            <button type="button" class="remove-field-btn" title="Remove">X</button>
        `;
        educationFields.appendChild(div);
    });

    // Add skill input
    addSkillBtn.addEventListener('click', function () {
        const div = document.createElement('div');
        div.classList.add('field-row');
        div.innerHTML = `
            <input type="text" name="skills[]" class="form-control" placeholder="Enter skill">
            <button type="button" class="remove-field-btn" title="Remove">X</button>
        `;
        skillFields.appendChild(div);
    });

    // Add interest input
    addInterestBtn.addEventListener('click', function () {
        const div = document.createElement('div');
        div.classList.add('field-row');
        div.innerHTML = `
            <input type="text" name="interests[]" class="form-control" placeholder="Enter interest">
            <button type="button" class="remove-field-btn" title="Remove">X</button>
        `;
        interestFields.appendChild(div);
    });

    // Remove field functionality
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-field-btn')) {
            e.target.parentElement.remove();
        }
    });
});
</script>
@endsection
