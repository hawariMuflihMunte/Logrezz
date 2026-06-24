@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Seminar</h4>
                <a href="/mahasiswa/jadwal-seminar" class="btn btn-md btn-warning float-end">Jadwal Seminar</a>
            </div>
            <div class="card-body">
                <table class="table table-nowrap">
                    <tr>
                        <th>Tahun Akademik</th>
                        <td>: </td>
                        <td>{{ $jadwal->semester->semester.' '.$jadwal->semester->name }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Buka Pendaftaran</th>
                        <td>: </td>
                        <td>{{ $jadwal->tgl_buka }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Tutup Pendaftaran</th>
                        <td>: </td>
                        <td>{{ $jadwal->tgl_tutup }}</td>
                    </tr>
                    <tr>
                        <th>Program Studi / Fakultas</th>
                        <td>: </td>
                        <td>{{ $jadwal->prodi->name }} / {{ $jadwal->prodi->fakultas->name }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Mahasiswa</h4>
            </div>
            <div class="card-body">
                <table class="table table-nowrap">
                    <tr>
                        <th>Nama</th>
                        <td>: </td>
                        <td>
                            {{ $mahasiswa->name  }}<br>
                            NIM : {{ $mahasiswa->nim }}
                        </td>
                    </tr>
                    <tr>
                        <th>Pembimbing</th>
                        <td>: </td>
                        <td>
                            @foreach ($mahasiswa->pembimbing as $pembimbing)
                                {{ $loop->iteration.'. '.$pembimbing->dosen->name }}<br>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th>Penguji</th>
                        <td>: </td>
                        <td>
                            @php
                                $penguji = $mahasiswa->penguji;
                            @endphp
                            @if ($penguji)
                                @foreach ($penguji as $item)
                                    {{ $loop->iteration. '. '.$item->dosen->name }}<br>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Pendaftaran Seminar</h4>
                
            </div><!-- end card header -->

            <div class="card-body">
                @foreach ($lampirans as $l)
                <form action="/mahasiswa/daftar-seminar/upload" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">{{ $l['nama'] }} <span class="text-danger">*</span></label><br>
                            <small class="text-danger">type : {{ $l['type'] }} | max size : {{ $l['size'] }}</small>
                        </div>
                        <div class="col-lg-6">
                            <input type="file" name="{{ $l['slug'] }}" class="form-control" value="{{ old('mhs_nim', $mahasiswa->nim) }}" readonly>
                            <input type="hidden" name="lamp_slug" value="{{ old('lamp_slug',$l['slug']) }}">
                            <input type="hidden" name="jadwal_id" value="{{ old('jadwal_id',$jadwal->id) }}">
                            <small><a href="{{ URL::asset($l['file']) }}" target="_blank">{{ $l['fileName'] }}</a></small>
                            @error($l['slug']) 
                            <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-lg-3">
                            @if ($peserta)
                                @if ($peserta->status_berkas == '1')
                                    <button type="button" class="btn btn-md btn-success" type="submit" disabled>Berkas sudah diverifikasi</button>
                                    @else
                                        <button class="btn btn-md btn-primary" type="submit">Upload</button>
                                        @endif
                                        @else
                                        <button class="btn btn-md btn-primary" type="submit">Upload</button>
                            @endif
                            </div>
                    </div>
                </form>
                    @endforeach
                    @if (!$peserta)
                        @if($final)
                        <div class="text-center" style="margin-top: 30px">
                            <a href="/mahasiswa/daftar-seminar/daftar/{{ $jadwal->slug }}" class="btn btn-lg btn-success" type="submit">Daftar Seminar</a>
                        </div>
                        @endif
                    @else
                        @if ($peserta->status_berkas =='0')
                            <div class="alert alert-success" style="text-align: center">Koordinator TGA sedang melakukan verifikasi berkas anda, silahkan cek sistem dan email anda secara berkala</div>
                        @elseif ($peserta->status_berkas =='1')
                            <div class="alert alert-success" style="text-align: center">Berkas terverifikasi anda sudah terdaftar sebagai peserta seminar</div>
                        @endif
                    @endif
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
    const name = document.querySelector('#name');
    const slug = document.querySelector('#slug');

    name.addEventListener('change', function() {
        fetch('/slugDosen?name=' + name.value)
            .then(response => response.json())
            .then(data => slug.value = data.slug)
    });

</script>
@endsection
