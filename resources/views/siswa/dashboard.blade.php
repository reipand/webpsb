@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Halo, {{ $user->name }}</h2>

  @if($app)
    <p><strong>Status Pengumuman:</strong>
      @if($app->status_pengumuman === 'lulus')
        <span class="badge bg-success">Lulus</span>
      @elseif($app->status_pengumuman === 'tidak_lulus')
        <span class="badge bg-danger">Tidak Lulus</span>
      @else
        <span class="badge bg-secondary">Pending</span>
      @endif
    </p>
  @else
    <p>Anda belum mengisi formulir pendaftaran.</p>
  @endif

  <form method="POST" action="{{ route('siswa.logout') }}">
    @csrf
    <button type="submit" class="btn btn-outline-danger">Logout</button>
  </form>
</div>
@endsection
