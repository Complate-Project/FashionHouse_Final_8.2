<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Authorize Device</title>
</head>
<body>
    <h1>Authorize Device</h1>
    <p><strong>{{ $client->name }}</strong> is requesting permission to access your account.</p>
    @if (count($scopes) > 0)
        <p>This application will be able to:</p>
        <ul>
            @foreach ($scopes as $scope)
                <li>{{ $scope->description }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('passport.device.authorizations.approve') }}">
        @csrf
        <input type="hidden" name="auth_token" value="{{ $authToken }}">
        <button type="submit">Authorize</button>
    </form>
    <form method="POST" action="{{ route('passport.device.authorizations.deny') }}">
        @csrf
        @method('DELETE')
        <input type="hidden" name="auth_token" value="{{ $authToken }}">
        <button type="submit">Cancel</button>
    </form>
</body>
</html>
