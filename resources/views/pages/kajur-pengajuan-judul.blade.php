@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Mahasiswa</h4>
                {{-- <a href="/mahasiswa/create" class="btn btn-md btn-primary float-end">Tambah Mahasiswa</a> --}}
            </div><!-- end card header -->
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        {{-- <table class="table table-bordered dt-responsive nowrap table-striped align-middle" id="fixed-header"> --}}
                            <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama</th>
                                    {{-- <th scope="col">NIM</th> --}}
                                    <th scope="col">Jurusan/Prodi</th>
                                    <th scope="col">Judul diusulkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa as $m)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $m['name'] }} <br>
                                            NIM : {{ $m['nim'] }}<br>
                                        </td>
                                        <td>
                                            Jurusan : {{ $m['jurusan'] }} <br>
                                            Prodi : {{ $m['prodi'] }}
                                        </td>
                                        <td>
                                            @if ($m['judulApprove'] === 1)
                                            <span>Judul Sudah Disetujui</span><br>
                                            <a href="#" class="btn btn-sm btn-info" id="detail-judul" data-id={{ $m['nim'] }}>Detail</a>
                                            @else
                                                @if ($m['judul'] != 0)
                                                <a href="#" class="text-success" id="data-judul" data-id="{{ $m['nim'] }}">{{ $m['judul'] }}</a>
                                                {{-- @else
                                                <span class="text-danger">{{ $m->judul->count() }}</span> --}}
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->
<div id="detailJudulModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Judul dan Pembimbing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="detailJudulForm">
                </form>
            </div>
        </div>
    </div>
</div>

<div id="dataJudulModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Pesetujuan Judul dan Penugasan Pembimbing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/kajur/judul-dan-pembimbing" id="dataJudulForm" method="POST">
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal konfirmasi -->
<div id="konfirmasiModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Pembatalan Judul dan Pembimbing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/kajur/mahasiswa/pembatalan-judul" id="pembatalanJudul" method="POST">
                <div class="modal-body">
                    @csrf
                    @method('delete')
                    <input type="hidden" id="nim_mhs" name="nim_mhs">
                    Apakah Anda yakin ingin melakukan pembatalan?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="batalKonfirmasi">Tidak</button>
                    <button type="submit" class="btn btn-primary" id="konfirmasiAksiFinal">Ya, lakukan!</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example',);
});
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
    const tombolDetail = document.querySelectorAll('#detail-judul');
    
    tombolDetail.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            var dataId = this.getAttribute('data-id');

            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/detailJudul', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // document.getElementById('dataJudulForm').innerHTML = xhr.responseText;
                var dataJuduls = JSON.parse(xhr.responseText);
                // console.log(dataJuduls.judul);
                // var formContent = '';
                var formContent=`<strong>Judul</strong>`;
                formContent+=`<li>${dataJuduls.judul}</li>`;
                formContent+=`<br>`;
                formContent += `<strong>Pembimbing</strong>`;
                dataJuduls['pembimbing'].forEach(function (pembimbing) {
                    formContent+= `
                        <li>${pembimbing}</li>
                    `;
                })
                formContent += `<br><button id="konfirmasiAksi" class="btn btn-md btn-danger float-end">Batalkan</button>`;
                document.getElementById('detailJudulForm').innerHTML = formContent;
                $('#detailJudulModal').modal('show');

                // Menambahkan event listener untuk tombol konfirmasi
                document.getElementById('konfirmasiAksi').addEventListener('click', function() {
                    // Menampilkan modal konfirmasi
                    const mhsNim = document.querySelector('#nim_mhs');
                    mhsNim.value = dataId;
                    $('#konfirmasiModal').modal('show');
                    $('#detailJudulModal').modal('hide');
                });
            }
        };
        xhr.send('nim=' + dataId);
        })
    })

    // Event listener untuk tombol batal di dalam modal konfirmasi
    document.getElementById('batalKonfirmasi').addEventListener('click', function() {
        // Tindakan yang dilakukan jika pengguna mengklik 'Tidak'
        $('#konfirmasiModal').modal('hide');
        $('#detailJudulModal').modal('show');
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var csrfToken = "{{ csrf_token() }}";
        var viewDataJudul = document.querySelectorAll('#data-judul');
        viewDataJudul.forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                var dataId = this.getAttribute('data-id');

                var xhr = new XMLHttpRequest();
                xhr.open('POST', '/dataJudulByNim', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // document.getElementById('dataJudulForm').innerHTML = xhr.responseText;
                    var dataJuduls = JSON.parse(xhr.responseText);
                    var formContent = '';
                    dataJuduls.forEach(function (judul) {
                        formContent += `
                        <div class="form-check form-radio-success mb-3">
                            <input class="form-check-input" type="radio" name="judul" id="formradioRight9" value="${judul.slug}">
                            <label class="form-check-label" for="formradioRight9">
                                ${judul.judul}
                            </label>
                        </div>
                            `;
                    });
                    formContent += `
                        @csrf
                        <div class="col-md-12 mb-3">
                            <label for="fullnameInput" class="form-label">Pembimbing Utama</label>
                            <select class="form-select" name="pembimbing_1">
                                <option value="">Pilih..</option>
                                @foreach ($dosen as $d)
                                <option value="{{ $d->nidn }}">{{ $d->name }}--Bimbingan Saat Ini: {{ $d->jumlahBimbingan->count() }}</option>
                                @endforeach
                            </select>
                        </div>
                    `;
                    formContent += `
                        <div class="col-md-12 mb-3">
                            <label for="fullnameInput" class="form-label">Pembimbing Pendamping</label>
                            <select class="form-select" name="pembimbing_2">
                                <option value="">Pilih..</option>
                                @foreach ($dosen as $d)
                                <option value="{{ $d->nidn }}">{{ $d->name }}--Bimbingan Saat Ini: {{ $d->jumlahBimbingan->count() }}</option>
                                @endforeach
                            </select>
                        </div>
                    `;
                    formContent += `
                    <div class="col-lg-12">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    `;
                    // console.log(formContent);
                    document.getElementById('dataJudulForm').innerHTML = formContent;
                    $('#dataJudulModal').modal('show');
                }
            };
            xhr.send('nim=' + dataId);
            })
        })
    })
</script>
@endsection
