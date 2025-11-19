<!DOCTYPE html>
<html>
<head>
  <title>{{ $subjek }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">

  <p>Pesan ini dikirim oleh:</p>
  <ul>
    <li><strong>Nama:</strong> {{ $user->nama }}</li>
    <li><strong>Email:</strong> {{ $user->email }}</li>
    @if($user->role)
      <li><strong>Role:</strong> {{ $user->role->name }}</li>
    @endif
  </ul>

  <hr>

  <h3>Pesan:</h3>

  {{-- nl2br() akan mengubah baris baru (enter) menjadi <br> --}}
  <p style="white-space: pre-wrap;">{{ $pesan }}</p>

</body>
</html>
