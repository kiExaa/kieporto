@extends('layouts.admin')

@section('title', 'Certificates')

@section('content')
    <div class="page-head">
        <h1>Certificates</h1>
        <a class="btn" href="{{ route('admin.certificates.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($certificates->isEmpty())
            <div class="empty">Belum ada sertifikat.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Sertifikat</th><th>Penerbit</th><th>Tanggal</th><th>Featured</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($certificates as $certificate)
                        <tr>
                            <td>{{ $certificate->sort_order }}</td>
                            <td>
                                <div class="cell-flex">
                                    <img class="thumb-sm" src="{{ $certificate->thumb_url }}" alt="Sertifikat {{ $certificate->title }}" loading="lazy">
                                    <div>
                                        <strong>{{ $certificate->title }}</strong>
                                        @if ($certificate->certificate_number)<br><span class="muted">No. {{ $certificate->certificate_number }}</span>@endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $certificate->issuer }}</td>
                            <td>{{ $certificate->issue_date }}</td>
                            <td>{{ $certificate->featured ? 'Ya' : '-' }}</td>
                            <td><span class="badge badge-{{ $certificate->status }}">{{ $certificate->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ $certificate->image_url }}" target="_blank" rel="noopener">Lihat</a>
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.certificates.edit', $certificate) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.certificates.destroy', $certificate) }}"
                                          onsubmit="return confirm('Hapus sertifikat ini beserta gambarnya? Tindakan tidak bisa dibatalkan.')">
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