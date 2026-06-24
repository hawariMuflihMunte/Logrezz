@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Mahasiswa</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>Nama</th>
                        <td>: </td>
                        <td>
                            {{ $peserta->mahasiswa->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->fakultas->name }}</td>
                    </tr>
                    <tr>
                        <th>Program Studi / Jurusan</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->prodi->name }} / {{ $peserta->mahasiswa->jurusan->name }}</td>
                    </tr>
                    <tr>
                        <th>Judul Tugas Akhir</th>
                        <td>: </td>
                        <td>{{ $peserta->mahasiswa->judulLulus->judul }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Seminar</th>
                        <td>:</td>
                        <td>
                            @switch($jadwal->jenis_seminar)
                                @case('1')
                                    {{ 'Seminar Proposal' }}
                                    @break
                                @case('2')
                                    {{ 'Seminar Hasil' }}
                                    @break
                                @case('3')
                                    {{ 'Sidang Kolokium' }}
                                    @break
                            
                                @default
                                {{ 'Seminar Proposal' }}
                                @break
                            @endswitch
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Penilaian</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jadwal-seminar/create" class="btn btn-md btn-primary float-end">Tambah Jadwal</a> --}}
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table table-wrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Kategori Penilaian</th>
                                    <th scope="col">%</th>
                                    <th scope="col">Maksimal</th>
                                    <th scope="col">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($status == 'create')
                                    <form action="/dosen/penilaian/create" method="post">
                                @else
                                    <form action="/dosen/penilaian/update" method="post">
                                @endif
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $jadwal->id }}">
                                    <input type="hidden" name="nim" value="{{ $peserta->mahasiswa->nim }}">
                                @foreach ($kategori as $key)
                                @php
                                    $nilai = $key->nilai->where('dosen_peserta_id', $peserta->id)->where('peserta_id', $peserta->peserta_id)->first();
                                    // dd($nilai);
                                @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $key->name }}</td>
                                        <td>{{ $key->persentase }}</td>
                                        <td>{{ $key->maksimal }}</td>
                                        <td>
                                            <input type="number" class="form-control" name="{{ $key->slug }}" autocomplete="off" value="{{ old($key->slug, $nilai==null ? '0':$nilai->nilai ) }}">
                                            @error($key->slug)
                                                <small class="text text-danger">{{ $message }}</small>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="" class="form-label">Status</label>
                                    <select name="status_lulus" id="status_lulus" class="form-select">
                                        <option value="">- Pilih Status -</option>
                                        @if ($jadwal->jenis_seminar == '1')
                                            <option value="0" @selected(old('status_lulus', $peserta->status)=='0')>Tidak Layak</option>
                                            <option value="1" @selected(old('status_lulus', $peserta->status)=='1')>Layak</option>
                                        @else
                                            <option value="0" @selected(old('status_lulus', $peserta->status)=='0')>Tidak Lulus</option>
                                            <option value="1" @selected(old('status_lulus', $peserta->status)=='1')>Lulus</option>
                                        @endif
                                    </select>
                                    @error('status_lulus')
                                    <small class="text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="" class="form-label">Komentar</label>
                                    <textarea type="text" class="form-control" name="komentar">{{ old('komentar', $peserta->komentar) }}</textarea>
                                    @error('komentar')
                                    <small class="text text-danger">{{ $message }}</small>
                                @enderror
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-md btn-primary" type="submit">Simpan</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example',);
});
</script>
@endsection
