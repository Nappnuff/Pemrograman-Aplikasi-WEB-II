<x-admin-layout title="Daftar Agenda">

    <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary mb-3">Tambah Agenda</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th width="200px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($agendas as $agenda)
            <tr>
                <td>{{ $agenda->title }}</td>
                <td>{{ $agenda->event_date->format('d M Y') }}</td>
                <td>
                    @if($agenda->is_public)
                    <span class="badge bg-success">Publik</span>
                    @else
                    <span class="badge bg-secondary">Private</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.agenda.edit', $agenda->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.agenda.destroy', $agenda->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus agenda?')" class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $agendas->links() }}

</x-admin-layout>
