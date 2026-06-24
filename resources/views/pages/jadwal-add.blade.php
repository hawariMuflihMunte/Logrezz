@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Tambah Jadwal Seminar</h4>
                <a href="/jadwal-seminar" class="btn btn-md btn-warning float-end">Jadwal Seminar</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/jadwal-seminar" method="post">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Semester</label>
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="Semester" name="semester" value="{{ old('semester', $tahunAkademik->semester.' '.$tahunAkademik->name) }}" readonly>
                            @error('semester')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Program Studi</label>
                        </div>
                        <div class="col-lg-4">
                            <select name="prodi_kode" class="form-select" id="prodi_kode">
                                {{-- <option value="">Pilih...</option> --}}
                                @foreach ($prodi as $p)
                                    <option value="{{ $p->kode }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                            @error('prodi')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tanggal Buka</label>
                        </div>
                        <div class="col-lg-3">
                            <input type="date" class="form-control" placeholder="Tanggal Buka" data-provide="datepicker" name="tgl_buka" autocomplete="off">
                            {{-- <input class="datepicker" data-date-format="mm/dd/yyyy"> --}}
                            @error('tgl_buka')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tanggal Tutup</label>
                        </div>
                        <div class="col-lg-3">
                            <input type="date" class="form-control" placeholder="Tanggal Tutup" data-provider="flatpickr" data-date-format="Y-m-d" name="tgl_tutup">
                            @error('tgl_tutup')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Jenis Seminar</label>
                        </div>
                        <div class="col-lg-4">
                            <select name="jenis_seminar" id="jenis_seminar" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="1">Seminar Proposal</option>
                                <option value="2">Seminar Hasil</option>
                                <option value="3">Sidang Akhir</option>
                            </select>
                            @error('jenis_seminar')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <hr>
                    <h4>Setting Lampiran</h4>
                    @foreach ($lampiran as $l)
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">{{ $l->name }}</label>
                        </div>
                        <div class="col-lg-3">
                            <input type="radio" class="form-check-input" name="status_file_{{ $l->id }}" value="1" checked>
                            <label class="form-check-label" for="flexRadioDefault1">
                                    Gunakan
                            </label>
                            <input type="radio" class="form-check-input" name="status_file_{{ $l->id }}" value="0" style="margin-left: 50px">
                            <label class="form-check-label" for="flexRadioDefault1">
                                    Tidak
                            </label>
                            {{-- @error('tgl_tutup')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror --}}
                        </div>
                    </div>
                    @endforeach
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
<!-- flatpickr.js -->
{{-- <script src='{{ URL::asset('build/libs/flatpickr/flatpickr.min.js') }}'></script> --}}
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
