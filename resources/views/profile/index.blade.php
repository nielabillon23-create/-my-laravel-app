@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'View and update your account information')

@section('content')
<div class="row g-3">
    <!-- Profile Picture Card -->
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="mb-3">
                @if($user->profile_picture)
                    <img src="{{ asset('storage/profiles/' . $user->profile_picture) }}"
                         class="rounded-circle" style="width:100px;height:100px;object-fit:cover;border:3px solid #4f46e5;">
                @else
                    <div style="width:100px;height:100px;border-radius:50%;background:#4f46e5;color:#fff;font-size:2.5rem;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
            <p class="text-muted small mb-3">{{ $user->email }}</p>

            <form action="{{ route('profile.picture') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <input type="file" name="profile_picture" class="form-control form-control-sm" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-camera me-1"></i>Upload Picture
                </button>
            </form>

            <hr>
            <div class="text-start small text-muted">
                <div class="mb-1"><i class="bi bi-calendar me-2"></i>Joined {{ $user->created_at->format('M d, Y') }}</div>
                @if($user->gender)<div class="mb-1"><i class="bi bi-gender-ambiguous me-2"></i>{{ $user->gender }}</div>@endif
                @if($user->phone)<div class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $user->phone }}</div>@endif
                @if($user->address)<div class="mb-1"><i class="bi bi-geo-alt me-2"></i>{{ $user->address }}</div>@endif
            </div>
        </div>
    </div>

    <!-- Edit Profile Card -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Profile
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select gender</option>
                                <option value="Male" {{ $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $user->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ $user->gender == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ $user->address }}</textarea>
                        </div>

                        <div class="col-12"><hr class="my-1"><p class="text-muted small mb-0">Change Password (leave blank to keep current)</p></div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 characters">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection