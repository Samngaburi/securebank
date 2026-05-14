@extends('layouts.app')

@section('title', 'Withdraw Funds')

@section('content')

<table class="w-1/2">
    <thead>
        <tr><th>User</th><th>Balance</th><th>Limit</th><th>Status</th><th>Actions</th></tr>
    </thead>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>${{ number_format($user->balance, 2) }}</td>
        <td>
            <form action="{{ route('admin.users.limit', $user) }}" method="POST">
                @csrf
                <input type="number" name="overdraft_limit" value="{{ $user->overdraft_limit }}">
                <button type="submit">Update</button>
            </form>
        </td>
        <td>{{ $user->is_active ? 'Active' : 'Frozen' }}</td>
        <td>
            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                @csrf
                <button>{{ $user->is_active ? 'Freeze' : 'Unfreeze' }}</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection