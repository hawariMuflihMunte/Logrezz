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
                        <td>{{ \App\Helpers\DateHelper::formatTanggalIndonesia($jadwal->tgl_buka, 'EEEE, d MMMM yyyy') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Tutup Pendaftaran</th>
                        <td>: </td>
                        <td>{{ \App\Helpers\DateHelper::formatTanggalIndonesia($jadwal->tgl_tutup, 'EEEE, d MMMM yyyy') }}</td>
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
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Peserta</h4>
            </div>
            <div class="card-body">
                <table class="table table-nowrap">
                    <tr>
                        <th>Total Peserta</th>
                        <td>: </td>
                        <td>{{ $jadwal->peserta->where('status_berkas','1')->count() }}</td>
                    </tr>
                    <tr>
                        <th>Sudah dijadwalkan</th>
                        <td>: </td>
                        <td>{{ $jadwal->peserta->where('tanggal', '!=' ,'')->count() }}</td>
                    </tr>
                    <tr>
                        <th>Belum dijadwalkan</th>
                        <td>: </td>
                        <td>{{ $jadwal->peserta->where('tanggal', '')->count() }}</td>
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
                                    <th scope="col">Jadwal</th>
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
                                                // dd($pengujis)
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
                                            @if ($p->tanggal == '')
                                                <span class="badge text-bg-dark">Belum dijadwalkan</span>
                                            @else
                                                Tanggal Seminar : {{ \App\Helpers\DateHelper::formatTanggalIndonesia($p->tanggal, 'EEEE, d MMMM yyyy') }}<br>
                                                
                                                Ruang : {{ $p->ruang }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($p->tanggal != '')
                                                {{-- <span class="badge text-bg-success">Berkas Terverifikasi</span><br> --}}
                                                <button class="btn btn-sm btn-danger" id="batalkan" data-id="{{ $p->id }}">Batal</button>
                                            @else
                                                <button class="btn btn-sm btn-info" id="jadwal-mahasiswa" data-id="{{ $p->id }}">Jadwalkan</button>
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
<div id="addJadwalModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Penjadwalan Seminar Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/koordinator/jadwalkan-peserta" id="addJadwalModal" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Mahasiswa</label>
                                <input name="mhs" id="mhs" class="form-control" data-provider="flatpickr" data-date-format="Y-m-d" autocomplete="off" readonly>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Judul</label>
                                <textarea name="judul" id="judul" class="form-control" readonly></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Tanggal Seminar</label>
                                <input name="tanggal" id="tgl_seminar" class="form-control" data-provider="flatpickr" data-date-format="Y-m-d" autocomplete="off" type="date">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Ruang Seminar</label>
                                <input type="text" name="ruang" class="form-control" id="ruang">
                                <input type="hidden" name="id" class="form-control" id="id">
                            </div>
                        </div>
                        {{-- <h6>Berkas Seminar</h6> --}}
                        <div id="penguji">
                        </div>
                        <div class="col-lg-12">
                            <div class="text-end">
                                <button type="submit" class="btn btn-md btn-success">Jadwalkan</button>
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
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
{{-- <script type='text/javascript' src='{{ URL::asset('build/libs/flatpickr/flatpickr.min.js') }}'></script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example',);
});
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
    const tombolJadwal = document.querySelector('#jadwal-mahasiswa');
    
    // inisiasi form-input
    var judul = document.querySelector('#judul');
    var nama = document.querySelector('#mhs');
    var id = document.querySelector('#id');

    tombolJadwal.addEventListener('click', function (e) {
        e.preventDefault();
        idPeserta = this.getAttribute('data-id');
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '/pesertaSeminar', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                var dataPeserta = JSON.parse(xhr.responseText);

                var formContent = '';
                if (dataPeserta["jenis_seminar"] == "1") {
                    formContent += `
                        <hr>
                        <h4>Penguji</h4><br>
                    `;
                    formContent += `
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Penguji I</label>
                                <select class="form-select" name="penguji_1" id="penguji_1">

                                </select>
                            </div>
                        </div>
                    `;

                    formContent += `
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="">Penguji II</label>
                                <select class="form-select" name="penguji_2" id="penguji_2">

                                </select>
                            </div>
                        </div>
                    `;
                }
                // dataPeserta["lampirans"].forEach(function (lampiran) {
                //     formContent += `
                //         <li>
                //             <a href="../../${lampiran['file']}" target="_blank">${lampiran['nama']}</a>
                //         </li>
                //     `;
                // });

                judul.value = dataPeserta["judul"];
                nama.value = dataPeserta["mahasiswa"];
                id.value = idPeserta;

                document.getElementById('penguji').innerHTML = formContent;

                // Misalkan ini adalah array dosen yang Anda dapatkan dari respons server
                var dosen = dataPeserta["dosen"];
                console.log(dataPeserta);
                

                // Fungsi untuk mengisi elemen select dengan opsi dosen
                function populateSelect(selectId, dosen) {
                    var selectElement = document.querySelector(selectId);
                    dosen.forEach(function(dosenItem) {
                        var option = document.createElement('option');
                        option.value = dosenItem.nidn; // Atau dosenItem.nidn, sesuaikan dengan kebutuhan Anda
                        option.textContent = `${dosenItem.name} | Mahasiswa di uji : ${dosenItem.penguji}`;
                        selectElement.appendChild(option);
                    });
                }

                console.log(populateSelect);
                // Mengisi elemen select untuk Penguji I
                populateSelect('#penguji_1', dosen);

                // Mengisi elemen select untuk Penguji II
                populateSelect('#penguji_2', dosen);
            }
            
            // document.getElementById('penguji').innerHTML = formContent;
            $('#addJadwalModal').modal('show');
        };
        xhr.send('id=' + idPeserta);
    })
</script>
@endsection
