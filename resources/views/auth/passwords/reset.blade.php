@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="usrForms">
                <div class="usrForms-header">{{ __('Reset Password') }}</div>

                <div class="usrForms-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        
                        {{-- The secret token from the email link: proves this reset was requested --}}
                        <input type="hidden" name="token" value="{{ $token }}">

                        <p class=usrForms-subheader>Choose a new password (at least 8 characters).</p>
                        
                        <div class="form-group row">
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email">
                                <span></span>
                                <label for="email">{{ __('E-Mail Address') }}</label>
                            </div>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" autofocus>
                                <span></span>
                                <label for="email">{{ __('New Password') }}</label>
                            </div>

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                <span></span>
                                <label for="password-confirm">{{ __('Confirm New Password') }}</label>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Reset Password') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
