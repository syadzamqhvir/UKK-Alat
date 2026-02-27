@extends('admin.dashboard')

@section('content')

<div class="container mt-4">

    <h3>Data Peminjaman</h3>

    <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary mb-3">
        Tambah Peminjaman
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>

            @forelse($peminjaman as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->user->name ?? '-' }}</td>

                <td>{{ $item->alat->nama ?? '-' }}</td>

                <td>{{ $item->jumlah }}</td>

                <td>{{ $item->tanggal_pinjam }}</td>

                <td>{{ $item->tanggal_kembali }}</td>

                <td>
                    @if($item->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($item->status == 'disetujui')
                        <span class="badge bg-success">Disetujui</span>
                    @elseif($item->status == 'ditolak')
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-secondary">{{ $item->status }}</span>
                    @endif
                </td>

                <td>

                    <a href="{{ route('admin.peminjaman.edit', $item->id) }}"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('admin.peminjaman.destroy', $item->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="8" class="text-center">
                    Tidak ada data
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

</div>

@endsection
