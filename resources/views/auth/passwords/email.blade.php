@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="usrForms">
                <div class="usrForms-header">{{ __('Reset Password') }}</div>

                <div class="usrForms-body">

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        @if (session('Status'))
                            {{-- Shown after the email has been sent --}}
                            <p class="usrForms-status" role="status">{{ session('status') }}</p>
                        @endif

                        <p class="usrForms-subheader">Email the email  you registered with and we'll send you a link to choose a new password.</p>
                        
                        <div class="form-group row">

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                <span></spa>
                                <label for="email">{{ __('E-Mail Adress')}}</label>
                            </div>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group row mb-0">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Send Password Reset Link') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
