@extends('layout.admin')
@section('content')
    <h1 class="h3 mb-2 text-body">Change Password</h1>
    <div class="card shadow">
        <div class="card-header pt-4">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PATCH')
                <div class="form-group mb-3">
                    <label for="current_password" class="form-label">
                        Current Password</label>
                    <input type="password" class="form-control" name="current_password" id="current_password" required>
                    @error('current_password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" name="new_password" id="new_password" required>
                    @error('new_password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="new_password_confirmation" class="form-label">
                        Confirm New Password</label>
                    <input type="password" class="form-control" name="new_password_confirmation"
                        id="new_password_confirmation" required>
                    @error('new_password_confirmation')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-success">Update Password</button>
            </form>
        </div>
    </div>
@endsection
