@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Seminar</h4>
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
                    <tr>
                        <th>Jumlah Peserta</th>
                        <td>: </td>
                        <td>{{ $jadwal->peserta->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Peserta</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jadwal-seminar/create" class="btn btn-md btn-primary float-end">Tambah Jadwal</a> --}}
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama</th>
                                    {{-- <th scope="col">Judul TGA</th> --}}
                                    <th scope="col">Pembimbing</th>
                                    <th scope="col">Penguji</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peserta as $p)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $p->mahasiswa->name }}<br>
                                            NIM : {{ $p->mhs_nim }}
                                        </td>
                                        <td>
                                            @php
                                                $pembimbings = $p->mahasiswa->pembimbing;
                                            @endphp
                                            @foreach ($pembimbings as $pembimbing)
                                                {{ $pembimbing->dosen->name }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            @php
                                                $pengujis = $p->mahasiswa->penguji;
                                                // dd($pengujis->count())
                                            @endphp
                                            @if ($pengujis->count())
                                                @foreach ($pengujis as $penguji)
                                                    {{ $penguji->dosen->name }}<br>
                                                @endforeach
                                            @else
                                                <span class="badge text-bg-warning">Belum ditunjuk</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($p->status_berkas == '1')
                                                <span class="badge text-bg-success">Berkas Terverifikasi</span><br>
                                                @if ($p->ruang == '' || $p->tanggal == '')
                                                <button class="btn btn-sm btn-danger" id="batalkan" data-id="{{ $p->id }}">Batal</button>
                                                @endif
                                            @else
                                                <button class="btn btn-sm btn-info" id="detail-mahasiswa" data-id="{{ $p->id }}">Detail</button>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Detail Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/jadwal-seminar/verifikasi-peserta" id="detailJudulForm" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Nama</label>
                                <input type="text" name="name" class="form-control" id="name">
                                <input type="hidden" name="id" class="form-control" id="id">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Judul</label>
                                <textarea name="judul" id="judul" class="form-control"></textarea>
                            </div>
                        </div>
                        <h6>Berkas Seminar</h6>
                        <div id="berkas-seminar">
                        </div>
                        <div class="col-lg-12">
                            <div class="text-end">
                                {{-- <button type="button" class="btn btn-md btn-info">Kirim Pesan</button> --}}
                                <button type="submit" class="btn btn-md btn-success">Verifikasi</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
{{-- <script src="{{ URL::asset('build/js/app.js') }}"></script> --}}
{{-- <script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example',);
});
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
    const tombolDetail = document.querySelectorAll('#detail-mahasiswa');
    
    // inisiasi form-input
    var judul = document.querySelector('#judul');
    var nama = document.querySelector('#name');
    var id = document.querySelector('#id');
    
    tombolDetail.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            idPeserta = this.getAttribute('data-id');
            console.log(idPeserta);
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/detailPeserta', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var dataPeserta = JSON.parse(xhr.responseText);

                    var formContent = '';
                    dataPeserta["lampirans"].forEach(function (lampiran) {
                        formContent += `
                            <li>
                                <a href="../../${lampiran['file']}" target="_blank">${lampiran['nama']}</a>
                            </li>
                        `;
                    });

                    judul.value = dataPeserta["judul"];
                    nama.value = dataPeserta["mahasiswa"];
                    id.value = idPeserta;
                }
                
                document.getElementById('berkas-seminar').innerHTML = formContent;
                $('#detailJudulModal').modal('show');
            };
            xhr.send('id=' + idPeserta);
        })
    })
</script>
@endsection
