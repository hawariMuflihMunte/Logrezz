@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Dosen</h4>
                <a href="/dosen" class="btn btn-md btn-warning float-end">Dosen</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/dosen/{{ $dosen->slug }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nidn" class="form-label">NIDN</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nidn" name="nidn" value="{{ old('nidn',$dosen->nidn) }}">
                            @error('nidn')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nip" class="form-label">NIP</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="NIP" name="nip" value="{{ old('nip', $dosen->nip) }}">
                            @error('nip')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="name" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ old('name', $dosen->name) }}">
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
                            <input type="text" class="form-control" placeholder="Nomor HP" name="no_hp" value="{{ old('no_hp', $dosen->no_hp) }}">
                            @error('no_hp')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="email" class="form-label">E-mail</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="E-mail" name="email" value="{{ old('email', $dosen->email) }}">
                            @error('email')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="pangkat-golongan" class="form-label">Pangkat Golongan</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="pangkatgolongan_id" class="form-control">
                                <option value="">Pilih...</option>
                                @foreach ($pangkatGolongan as $item)
                                    <option value="{{ $item->id }}" @selected($dosen->pangkatgolongan_id==$item->id) >{{ $item->pangkat.'/'.$item->golongan }}</option>
                                @endforeach
                            </select>
                            @error('pangkatgolongan_id')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="jabfung" class="form-label">Jabatan Fungsional</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="jabfung_id" class="form-control">
                                <option value="">Pilih...</option>
                                @foreach ($jabfung as $item)
                                    <option value="{{ $item->id }}" @selected($dosen->jabfung_id==$item->id) >{{ $item->jabatan }}</option>
                                @endforeach
                            </select>
                            @error('jabfung_id')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="prodi" class="form-label">Program Studi</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="prodi_kode" id="prodi" class="form-control">
                                <option value="">Pilih...</option>
                                @foreach ($prodi as $p)
                                    <option value="{{ $p->kode }}" @selected($dosen->prodi_kode == $p->kode) >{{ $p->name }}</option>
                                @endforeach
                            </select>
                            @error('prodi_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="jurusan" class="form-label">Jurusann</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="jurusan_nama" name="jurusan_nama" value="{{ old('jurusan_nama',$dosen->jurusan->name) }}" readonly>
                            <input type="hidden" class="form-control" id="jurusan_kode" name="jurusan_kode" value="{{ old('jurusan_kode', $dosen->jurusan->kode) }}">
                            @error('jurusan_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="fakultas" class="form-label">Fakultas</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="fakultas_nama" name="fakultas_nama" value="{{ old('fakultas_nama',$dosen->fakultas->name) }}" readonly>
                            <input type="hidden" class="form-control" id="fakultas_kode" name="fakultas_kode" value="{{ old('fakultas_kode', $dosen->fakultas->kode) }}">
                            @error('fakultas_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-md btn-primary" type="submit">Simpan</button>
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
    </script>
@endsection
`