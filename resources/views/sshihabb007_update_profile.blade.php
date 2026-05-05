@extends('shihab_layout')

@section('title', 'Update Profile')

@section('content')
<div style="max-width: 500px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px;">
    <h2 style="text-align:center;">Update Profile</h2>
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label>First Name:</label>
            <input type="text" name="first_name" value="{{ $user->first_name }}" style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Last Name:</label>
            <input type="text" name="last_name" value="{{ $user->last_name }}" style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Phone:</label>
            <input type="text" name="phone" value="{{ $user->phone }}" style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Update Profile</button>
    </form>
</div>
@endsection
