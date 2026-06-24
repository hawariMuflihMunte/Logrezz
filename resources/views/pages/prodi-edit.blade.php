@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Program Studi</h4>
                <a href="/prodi" class="btn btn-md btn-warning float-end">Program Studi</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/prodi/{{ $prodi->slug }}" method="post">
                    @method('put')
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Kode</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Kode" name="kode" value="{{ old('kode',$prodi->kode) }}">
                            @error('kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ old('name', $prodi->name) }}">
                            @error('name')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Jurusan</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="jurusan_kode" id="jurusan" class="form-control">
                                <option value="">Pilih...</option>
                                @foreach ($jurusan as $j)
                                    <option value="{{ $j->kode }}" @selected(old('jurusan_kode',$prodi->jurusan_kode)==$j->kode) >{{ $j->name }}</option>
                                @endforeach
                            </select>
                            @error('fakultas_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Fakultas</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="fakultas_nama" name="fakultas_nama" value="{{ old('fakultas_nama',$prodi->fakultas->name) }}" readonly>
                            <input type="hidden" class="form-control" id="fakultas_kode" name="fakultas_kode" value="{{ old('fakultas_kode', $prodi->fakultas->kode) }}">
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
    const jurusan = document.querySelector('#jurusan');
    const kodeFakultas = document.querySelector('#fakultas_kode');
    const namaFakultas = document.querySelector('#fakultas_nama');

    jurusan.addEventListener('change', function() {2
        fetch('/dataJurusan?kode=' + jurusan.value)
            .then(response => response.json())
            .then(data => {
                if (data.fakultas_kode && data.fakultas_nama) {
                    kodeFakultas.value = data.fakultas_kode;
                    namaFakultas.value = data.fakultas_nama;
                } else {
                    console.error('Data yang diterima tidak lengkap:', data);
                }
            })
            .catch(error => console.error('Error:', error));
    });

</script>
@endsection
`