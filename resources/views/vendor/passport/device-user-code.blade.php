<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Device Authorization</title>
</head>
<body>
    <h1>Enter your device code</h1>
    <form method="GET" action="{{ route('passport.device.authorizations.authorize') }}">
        <input type="text" name="user_code" value="{{ old('user_code') }}" placeholder="XXXX-XXXX" required>
        <button type="submit">Continue</button>
    </form>
    @error('user_code')
        <p style="color:red;">{{ $message }}</p>
    @enderror
</body>
</html>
