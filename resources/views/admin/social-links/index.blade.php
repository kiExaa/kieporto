@extends('layouts.admin')

@section('title', 'Social Links')

@section('content')
    <div class="page-head">
        <h1>Social Links</h1>
        <a class="btn" href="{{ route('admin.social-links.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($links->isEmpty())
            <div class="empty">Belum ada social link.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Platform</th><th>URL</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($links as $link)
                        <tr>
                            <td>{{ $link->sort_order }}</td>
                            <td>
                                <strong>{{ $link->platform }}</strong>
                                @if ($link->label)<br><span class="muted">{{ $link->label }}</span>@endif
                            </td>
                            <td>{{ $link->url }}</td>
                            <td><span class="badge badge-{{ $link->status }}">{{ $link->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.social-links.edit', $link) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.social-links.destroy', $link) }}"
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