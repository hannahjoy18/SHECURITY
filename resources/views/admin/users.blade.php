<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body style="background:#f6f8fc">
<div class="rainbow"></div>
<div class="admin-wrap">
    <a href="{{ route('landing') }}" class="logo" aria-label="ShecureInbox home">
        <img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox" style="height:40px">
    </a>

    <div class="admin-bar">
        <h1>Registered users ({{ $users->count() }})</h1>
        <a class="btn btn-primary" href="{{ route('admin.users.export') }}">Download Excel (.xlsx)</a>
    </div>

    <div class="tbl-card">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Full name</th>
                    <th>Contact number</th>
                    <th>Email address</th>
                    <th>Address</th>
                    <th>Gender</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->contact_number ?: '-' }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->address ?: '-' }}</td>
                        <td>{{ $user->gender ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>