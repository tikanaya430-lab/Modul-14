@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">My Profile</h2>
        <hr>

        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">User Information</h4>

                <p><strong>Name:</strong> {{ Auth::user()->name }}</p>

                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
@endsection
