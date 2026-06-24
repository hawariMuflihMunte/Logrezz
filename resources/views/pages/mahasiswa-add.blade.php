@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Tambah Data Mahasiswa</h4>
                <a href="/mahasiswa" class="btn btn-md btn-warning float-end">Mahasiswa</a>
            </div><!-- end card header -->
            <div class="card-body">
                <form action="/mahasiswa" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nim" class="form-label">NIM</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="NIM" name="nim" id="nim" value="{{ old('nim') }}" inputmode="numeric" required>
                            @error('nim')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="name" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" id="name" value="{{ old('name') }}" required>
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
                            <input type="tel" class="form-control" placeholder="Nomor HP" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" required inputmode="tel">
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
                            <input type="email" class="form-control" placeholder="Email" name="email" id="email" value="{{ old('email') }}" required inputmode="email">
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
                            <input type="text" class="form-control " id="tahunMasuk" name="tahun_masuk" value="{{ old('tahun_masuk') }}" required>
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
                            <input type="text" class="form-control" id="tanggalLahir" data-provider="flatpickr" data-date-format="d-m-Y" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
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
                            <select class="form-select" name="jenis_kelamin" id="jenisKelamin">
                                <option value="Laki-Laki" selected>Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="prodi" class="form-label">Prodi</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="prodi_kode" id="prodi" class="form-control" required>
                                <option value="">Pilih...</option>
                                @foreach ($prodi as $p)
                                    <option value="{{ $p->kode }}" @selected(old('prodi_kode') == $p->kode)>{{ $p->name }}</option>
                                @endforeach
                            </select>
                            @error('prodi_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="jurusan_nama" class="form-label">Jurusan</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="jurusan_nama" name="jurusan_nama" value="{{ old('jurusan_nama') }}" readonly>
                            <input type="hidden" class="form-control" id="jurusan_kode" name="jurusan_kode" value="{{ old('jurusan_kode') }}">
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
                            <input type="text" class="form-control" id="fakultas_nama" name="fakultas_nama" value="{{ old('fakultas_nama') }}" readonly>
                            <input type="hidden" class="form-control" id="fakultas_kode" name="fakultas_kode" value="{{ old('fakultas_kode') }}">
                            @error('fakultas_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-md btn-primary" type="submit">Tambah</button>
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
        $("#tahunMasuk").yearpicker({
            startYear: new Date().getFullYear() - 8,
            endYear: new Date().getFullYear(),
            year: new Date().getFullYear(),
        });
    });
</script>
@endsection
