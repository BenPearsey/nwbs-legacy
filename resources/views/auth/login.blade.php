@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Login Form -->
        <div class="login-form">
            <h1>No Worry Business Solutions Agent Portal</h1>
            <form method="POST" action="{{ \App\Helpers\RouteHelper::embeddedRoute('login') }}">
                @csrf
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="input-group">
                    <button type="submit">Login</button>
                </div>
            </form>
        </div>
    </div>
@endsection
