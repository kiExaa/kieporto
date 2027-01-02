@extends('layouts.admin')

@section('title', 'Experience')

@section('content')
    <div class="page-head">
        <h1>Experience</h1>
        <a class="btn" href="{{ route('admin.experiences.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($experiences->isEmpty())
            <div class="empty">Belum ada data pengalaman.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Posisi</th><th>Periode</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($experiences as $experience)
                        <tr>
                            <td>{{ $experience->sort_order }}</td>
                            <td>
                                <strong>{{ $experience->title }}</strong><br>
                                <span class="muted">{{ $experience->organization }}{{ $experience->location ? ' · ' . $experience->location : '' }}</span>
                            </td>
                            <td>{{ $experience->start_date }} – {{ $experience->end_date ?: 'Sekarang' }}</td>
                            <td><span class="badge badge-{{ $experience->status }}">{{ $experience->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.experiences.edit', $experience) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}"
                                          onsubmit="return confirm('Hapus data ini? Tindakan tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection