@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
    <div class="page-head">
        <h1>Projects</h1>
        <a class="btn" href="{{ route('admin.projects.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($projects->isEmpty())
            <div class="empty">Belum ada project.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Project</th><th>Featured</th><th>Screenshot</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td>{{ $project->sort_order }}</td>
                            <td>
                                <div class="cell-flex">
                                    @if ($project->cover_thumb_url)
                                        <img class="thumb-sm" src="{{ $project->cover_thumb_url }}" alt="Sampul {{ $project->title }}" loading="lazy">
                                    @endif
                                    <div>
                                        <strong>{{ $project->title }}</strong><br>
                                        <span class="muted">{{ $project->type }}{{ $project->type && $project->year ? ' · ' : '' }}{{ $project->year }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $project->featured ? 'Ya' : '-' }}</td>
                            <td>{{ $project->images_count }}</td>
                            <td><span class="badge badge-{{ $project->status }}">{{ $project->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                                          onsubmit="return confirm('Hapus project ini beserta semua gambarnya? Tindakan tidak bisa dibatalkan.')">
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