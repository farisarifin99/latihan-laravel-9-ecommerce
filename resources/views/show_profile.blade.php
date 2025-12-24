@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">{{ __('Profile') }}</div>

          <div class="card-body">
            @if ($errors->any())
              @foreach ($errors->all() as $error)
                <p style="color: red;">{{ $error }}</p>
              @endforeach
            @endif

            <form action="{{ route('edit_profile') }}" method="post">
              @csrf
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" placeholder="Name" class="form-control"
                  value="{{ $user->name }}">
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Email" class="form-control"
                  value="{{ $user->email }}" disabled>
              </div>
              <div class="form-group">
                <label for="role">Role</label>
                <input type="role" class="form-control" value="{{ $user->is_admin ? 'Admin' : 'Member' }}" disabled>
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Password" class="form-control">
              </div>
              <div class="form-group">
                <label for="password_confirmation">Confirm password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                  placeholder="Password confirmation" class="form-control">
              </div>
              <button type="submit" class="btn btn-primary mt-3">Update profile</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection