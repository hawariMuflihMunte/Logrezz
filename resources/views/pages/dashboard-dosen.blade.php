@extends('layouts.master')
@section('title') Dashboard Dosen @endsection
@section('content')

<div class="row project-wrapper">
    <div class="col-xxl-8">
        <!-- Danger Alert -->
        @if ($seminar->count() >= 1)
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <span class="ri-alert-fill"> </span>Pemberitahuan<br>
                <strong>Anda Memiliki {{ $seminar->count() }} Jadwal Seminar Terjadwal Dalam 3 Hari Kedepan</strong> Klik <strong><a href="/dosen/jadwal-seminar">di sini</a></strong> untuk detail
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="alert alert-info" role="alert">
            <span class="ri-information-fill"> </span>Informasi<br>
            Data Bimbingan yang ditampilkan pada Card adalah semua data Bimbingan anda pada sistem, anda dapat <strong>meng-klik</strong> angka pada card untuk melihat detail dari data bimbingan anda.
        </div>
        <div class="row">
            <div class="col-xl-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-primary text-primary rounded-2 fs-2">
                                    <i data-feather="user" class="text-primary"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 overflow-hidden ms-3">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Mahasiswa Bimbingan</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="/dosen/dashboard" class="counter-value" data-target="{{ count($data) }}">0</a></h4>
                                    {{-- <span class="badge badge-soft-danger fs-12"><i class="ri-arrow-down-s-line fs-13 align-middle me-1"></i>5.02 %</span> --}}
                                </div>
                                <p class="text-muted text-truncate mb-0">Semua Angkatan</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->

            <div class="col-xl-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-warning text-warning rounded-2 fs-2">
                                    <i data-feather="user" class="text-warning"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-medium text-muted mb-3">Belum Lulus</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="belum-lulus" class="counter-value" data-target="{{ $bimbinganBelum }}">0</a></h4>
                                    {{-- <span class="badge badge-soft-success fs-12"><i class="ri-arrow-up-s-line fs-13 align-middle me-1"></i>3.58 %</span> --}}
                                </div>
                                <p class="text-muted mb-0">Semua Angkatan</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->

            <div class="col-xl-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-success text-info rounded-2 fs-2">
                                    <i data-feather="user" class="text-info"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 overflow-hidden ms-3">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Lulus</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="lulus" class="counter-value" data-target="{{ $bimbinganSelesai }}">0</a></h4>
                                    {{-- <span class="badge badge-soft-danger fs-12"><i class="ri-arrow-down-s-line fs-13 align-middle me-1"></i>10.35 %</span> --}}
                                </div>
                                <p class="text-muted text-truncate mb-0">Semua Angkatan</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->
        </div><!-- end row -->
        <div class="row">
            <div class="card card-height-100">
                <div class="card-header d-flex align-items-center">
                    <h4 class="card-title flex-grow-1 mb-0">Mahasiswa Bimbingan</h4>
                    <div class="flex-shrink-0">
                        {{-- <a href="javascript:void(0);" class="btn btn-soft-info btn-sm">Export Report</a> --}}
                    </div>
                </div><!-- end cardheader -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-wrap table-centered align-middle" id="example">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th scope="col">Mahasiswa</th>
                                    {{-- <th scope="col">Judul</th> --}}
                                    <th scope="col">Proses Terakhir</th>
                                    <th scope="col">Pembimbing</th>
                                    <th scope="col">Penguji</th>
                                    <th scope="col" style="width: 10%;">Lama Bimbingan</th>
                                </tr><!-- end tr -->
                            </thead><!-- thead -->
                            <tbody>
                                @foreach ($data as $item)
                                {{-- @dd($item) --}}
                                    <tr>
                                        <td>
                                            {{ $item['name'] }}<br>
                                            NIM : {{ $item['nim'] }}
                                        </td>
                                        <td>
                                            @switch($item['proses'])
                                                @case(0)
                                                    Pengajuan Judul
                                                    @break
                                                @case(1)
                                                    Seminar Proposal
                                                    @break
                                                @case(2)
                                                    Seminar Hasil
                                                    @break
                                                @case(3)
                                                    Sidang Akhir
                                                    @break  
                                            
                                                @default
                                                    Pengajuan Judul
                                            @endswitch
                                        </td>
                                        <td>
                                            @php
                                                $pembimbing = $item['pembimbing'];
                                            @endphp
                                            @foreach ($pembimbing as $i)
                                                {{ $i->dosen->name }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            @php
                                                $penguji = $item['penguji'];
                                            @endphp
                                            @foreach ($penguji as $i)
                                                {{ $i->dosen->name }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            {{ $item['lama_bimbingan'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            
                        </table><!-- end table -->
                    </div>
    
                </div><!-- end card body -->
            </div><!-- end card -->
        </div><!-- end col -->
    </div><!-- end col -->

    <div class="col-xxl-4">
        <div class="card">
            <div class="card-header border-0">
                <h4 class="card-title mb-0">Seminar Terjadwal</h4>
            </div><!-- end cardheader -->
            <div class="card-body pt-0">
                <div class="upcoming-scheduled">
                    <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d M, Y" data-deafult-date="today" data-inline-date="true">
                </div>

                <h6 class="text-uppercase fw-semibold mt-4 mb-3 text-muted">Seminar:</h6>
                @foreach ($seminar as $s)
                <div class="mini-stats-wid d-flex align-items-center mt-3">
                    <div class="flex-shrink-0 avatar-sm">
                        <span class="mini-stat-icon avatar-title rounded-circle text-success bg-soft-success fs-4">
                            @switch($s->jadwal->jadwal_seminar)
                                @case('1')
                                    SP
                                    @break
                                @case('2')
                                    SH
                                    @break
                                @case('3')
                                    SK
                                    @break
                            
                                @default
                                    SP
                                    @break
                            @endswitch
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">{{ $s->mahasiswa->name }}</h6>
                        <p class="text-muted mb-0">{{ $s->mahasiswa->judulLulus->judul }}</p>
                    </div>
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">{{ \App\Helpers\DateHelper::formatTanggalIndonesia($s->tanggal, 'EEEE, d MMMM yyyy') }}</span></p>
                    </div>
                </div><!-- end -->
                @endforeach

                <div class="mt-3 text-center">
                    {{-- <a href="javascript:void(0);" class="text-muted text-decoration-underline">View all Events</a> --}}
                </div>

            </div><!-- end cardbody -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    });
</script>
<script>
    $(document).ready(function () {
        const getData = (status) => {
            $.ajax({
                method: 'POST',
                url: '/dosen/getBimbinganByStatus',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: status
                },
                dataType: 'json',
                success: function (dataBimbingan) {
                    // console.log(dataBimbingan);
                    updateTabelBimbingan(dataBimbingan);
                }
            })
        }
        let table = new DataTable('#example');
        const updateTabelBimbingan = (dataBimbingan) => {
            table.clear();
            table.rows.add(dataBimbingan.map(item => [
                `${item.name}<br>
                NIM: ${item.nim}`,
                item.proses,
                item.pembimbing.map(pembimbing => pembimbing.name).join('<br>'),
                item.penguji.map(penguji => penguji.name).join('<br>'),
                item.lama_bimbingan
            ]));
            table.draw();
        }
        $('#belum-lulus').click(function () {
            getData('belum-lulus');
        });
        $('#lulus').click(function () {
            getData('lulus');
        });
    })
</script>
@endsection
