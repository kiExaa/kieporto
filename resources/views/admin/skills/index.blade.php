@extends('layouts.admin')

@section('title', 'Skills')

@section('content')
    <div class="page-head">
        <h1>Skills</h1>
        <a class="btn" href="{{ route('admin.skills.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($skills->isEmpty())
            <div class="empty">Belum ada data skill.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Kategori</th><th>Skill</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($skills as $skill)
                        <tr>
                            <td>{{ $skill->sort_order }}</td>
                            <td>{{ $skill->category }}</td>
                            <td>
                                <strong>{{ $skill->name }}</strong>
                                @if ($skill->description)<br><span class="muted">{{ $skill->description }}</span>@endif
                            </td>
                            <td><span class="badge badge-{{ $skill->status }}">{{ $skill->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.skills.edit', $skill) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}"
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