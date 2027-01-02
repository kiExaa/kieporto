@extends('layouts.admin')

@section('title', 'Documents')

@section('content')
    <div class="page-head">
        <h1>Documents</h1>
        <a class="btn" href="{{ route('admin.documents.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($documents->isEmpty())
            <div class="empty">Belum ada dokumen.</div>
        @else
            <table>
                <thead>
                    <tr><th>Jenis</th><th>Judul</th><th>View</th><th>Download</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($documents as $document)
                        <tr>
                            <td><strong>{{ $document->typeLabel() }}</strong></td>
                            <td>{{ $document->title }}</td>
                            <td>{{ $document->preview_enabled ? 'Ya' : 'Tidak' }}</td>
                            <td>{{ $document->download_enabled ? 'Ya' : 'Tidak' }}</td>
                            <td><span class="badge badge-{{ $document->status }}">{{ $document->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.documents.file', $document) }}" target="_blank" rel="noopener">Lihat file</a>
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.documents.edit', $document) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.documents.destroy', $document) }}"
                                          onsubmit="return confirm('Hapus dokumen ini beserta file-nya? Tindakan tidak bisa dibatalkan.')">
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