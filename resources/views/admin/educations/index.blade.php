@extends('layouts.admin')

@section('title', 'Education')

@section('content')
    <div class="page-head">
        <h1>Education</h1>
        <a class="btn" href="{{ route('admin.educations.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($educations->isEmpty())
            <div class="empty">Belum ada data pendidikan.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Institusi</th><th>Tahun</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($educations as $education)
                        <tr>
                            <td>{{ $education->sort_order }}</td>
                            <td>
                                <strong>{{ $education->institution }}</strong><br>
                                <span class="muted">{{ $education->major }}{{ $education->degree ? ' · ' . $education->degree : '' }}</span>
                            </td>
                            <td>{{ $education->start_year }} – {{ $education->end_year ?: 'Sekarang' }}</td>
                            <td><span class="badge badge-{{ $education->status }}">{{ $education->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.educations.edit', $education) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.educations.destroy', $education) }}"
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