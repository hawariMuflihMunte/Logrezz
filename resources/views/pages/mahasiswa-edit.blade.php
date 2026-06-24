@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Mahasiswa</h4>
                <a href="/mahasiswa" class="btn btn-md btn-warning float-end">Mahasiswa</a>
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/mahasiswa/{{ $mahasiswa->slug }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nim" class="form-label">NIM</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="NIM" name="nim" value="{{ $mahasiswa->nim }}" inputmode="numeric" required>
                            @error('kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="name" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ $mahasiswa->name }}" required>
                            @error('name')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="tel" class="form-control" placeholder="Nomor HP" name="no_hp" id="no_hp" value="{{ $mahasiswa->no_hp }}" required inputmode="tel">
                            @error('no_hp')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="email" class="form-label">Email</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="email" class="form-control" placeholder="Email" name="email" id="email" value="{{ $mahasiswa->email }}" required inputmode="email">
                            @error('email')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="tahunMasuk" class="form-label">Tahun Masuk</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control " id="tahunMasuk" name="tahun_masuk" value="{{ $mahasiswa->tahun_masuk }}" inputmode="numeric" required>
                            @error('tahun_masuk')
                                    <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="tanggalLahir" class="form-label">Tanggal Lahir</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="tanggalLahir" data-provider="flatpickr" data-date-format="d-m-Y" name="tanggal_lahir" value="{{ Date('d-m-Y', strtotime($mahasiswa->tgl_lahir)) }}" required>
                            @error('tanggal_lahir')
                                    <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="jenisKelamin">Jenis Kelamin</label>
                        </div>
                        <div class="col-lg-9">
                            <select class="form-select" name="jenis_kelamin">
                                <option value="Laki-Laki" @if ($mahasiswa->jenis_kelamin == 'Laki-Laki') selected @endif>Laki-Laki</option>
                                <option value="Perempuan" @if ($mahasiswa->jenis_kelamin == 'Perempuan') selected @endif>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="prodi" class="form-label">Program Studi</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="prodi_kode" id="prodi" class="form-control" required>
                                <option value="">Pilih...</option>
                                @foreach ($prodi as $p)
                                    <option value="{{ $p->kode }}" @selected($mahasiswa->prodi_kode == $p->kode)>{{ $p->name }}</option>
                                @endforeach
                            </select>
                            @error('prodi_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="jurusan" class="form-label">Jurusan</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="jurusan_nama" name="jurusan_nama" value="{{ $mahasiswa->jurusan->name }}" readonly>
                            <input type="hidden" class="form-control" id="jurusan_kode" name="jurusan_kode" value="{{ $mahasiswa->jurusan_kode }}">
                            @error('jurusan_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="fakultas_nama" class="form-label">Fakultas</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="fakultas_nama" name="fakultas_nama" value="{{ $mahasiswa->fakultas->name }}" readonly>
                            <input type="hidden" class="form-control" id="fakultas_kode" name="fakultas_kode" value="{{ $mahasiswa->fakultas_kode }}">
                            @error('fakultas_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalUpdate">Ubah</button>
                    </div>
                    <div id="modalUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalUpdateLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalUpdateLabel">Ubah Data ?</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <h5 class="fs-15">
                                        Apakah kamu yakin ingin mengubah data mahasiswa ini ?
                                    </h5>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning">Ya</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
    const prodi = document.querySelector('#prodi');
    const kodeFakultas = document.querySelector('#fakultas_kode');
    const namaFakultas = document.querySelector('#fakultas_nama');
    const kodeJurusan = document.querySelector('#jurusan_kode');
    const namaJurusan = document.querySelector('#jurusan_nama');

    prodi.addEventListener('change', function() {
        fetch('/dataProdi?kode=' + prodi.value)
            .then(response => response.json())
            .then(data => {
                if (data.fakultas_kode && data.fakultas_nama && data.jurusan_kode && data.jurusan_nama) {
                    kodeFakultas.value = data.fakultas_kode;
                    namaFakultas.value = data.fakultas_nama;
                    kodeJurusan.value = data.jurusan_kode;
                    namaJurusan.value = data.jurusan_nama;
                } else {
                    console.error('Data yang diterima tidak lengkap:', data);
                }
            })
            .catch(error => console.error('Error:', error));
    });

    $(document).ready(function() {
        $('#tahunMasuk').yearpicker({
            startYear: new Date().getFullYear() - 8,
            endYear: new Date().getFullYear(),
            year: {{ $mahasiswa->tahun_masuk }}
        });
    });
</script>
@endsection
