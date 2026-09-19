@extends('layouts.app')

@section('title')
    Profile
@endsection

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Profile</h2>
        <p class="text-muted small mb-0">Manage your account information and security settings.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection
