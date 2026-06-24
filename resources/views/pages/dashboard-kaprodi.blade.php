@extends('layouts.master')
@section('title') Dashboard Ketua Jurusan @endsection
@section('content')

<div class="row project-wrapper">
    <div class="col-xxl-12">
        <div class="alert alert-info" role="alert">
            <span class="ri-information-fill"></span>Informasi<br>
            Data pada card <strong>Seminar Proposal, Seminar Hasil, Sidang Akhir</strong> adalah data pada <strong>Tahun Akademik Berjalan ({{ $tahunAktif->semester.' '.$tahunAktif->name }}),</strong> Anda dapat melihat detail data dengan <strong>meng-klik</strong> angka yang ditampilkan pada card
        </div>
        <div class="row">
            <div class="col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-danger text-danger rounded-2 fs-2">
                                    <i data-feather="user" class="text-danger"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 overflow-hidden ms-3">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Pengajuan Judul</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="sedang">{{ $mahasiswaJudul->count() }}</a></h4>
                                    <form action="/detail/pengajuan-judul" target="_blank" method="post">
                                        @csrf
                                        <input type="hidden" name="card" value="Pengajuan Judul">
                                        <input type="hidden" name="key" value="prodi">
                                        <input type="hidden" name="prodi" value="{{ Auth::user()->dosen->kaprodi->prodi_kode }}">
                                        <button type="submit" class="btn btn-sm btn-soft-danger fs-12" style="outline: none; box-shadow: none;">
                                            Lihat Detail
                                        </button>                                        
                                    </form>
                                </div>
                                <p class="text-muted text-truncate mb-0">{{ $tahunAktif->semester.' '.$tahunAktif->name }}</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->
            <div class="col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-primary text-primary rounded-2 fs-2">
                                    <i data-feather="user" class="text-primary"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 overflow-hidden ms-3">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Seminar Proposal</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="sedang">{{ $mahasiswaProposal->count() }}</a></h4>
                                    <form action="/detail/seminar-proposal" target="_blank" method="post">
                                        @csrf
                                        <input type="hidden" name="card" value="Seminar Proposal">
                                        <input type="hidden" name="key" value="prodi">
                                        <input type="hidden" name="prodi" value="{{ Auth::user()->dosen->kaprodi->prodi_kode }}">
                                        <button type="submit" class="btn btn-sm btn-soft-primary fs-12" style="outline: none; box-shadow: none;">
                                            Lihat Detail
                                        </button>                                        
                                    </form>
                                </div>
                                <p class="text-muted text-truncate mb-0">{{ $tahunAktif->semester.' '.$tahunAktif->name }}</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->

            <div class="col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-warning text-warning rounded-2 fs-2">
                                    <i data-feather="user" class="text-warning"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-medium text-muted mb-3">Seminar Hasil</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="belum">{{ $mahasiswaHasil->count() }}</a></h4>
                                    <form action="/detail/seminar-hasil" target="_blank" method="post">
                                        @csrf
                                        <input type="hidden" name="card" value="Seminar Hasil">
                                        <input type="hidden" name="key" value="prodi">
                                        <input type="hidden" name="prodi" value="{{ Auth::user()->dosen->kaprodi->prodi_kode }}">
                                        <button type="submit" class="btn btn-sm btn-soft-warning fs-12" style="outline: none; box-shadow: none;">
                                            Lihat Detail
                                        </button>                                        
                                    </form>
                                </div>
                                <p class="text-muted text-truncate mb-0">{{ $tahunAktif->semester.' '.$tahunAktif->name }}</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->

            <div class="col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-success text-info rounded-2 fs-2">
                                    <i data-feather="user" class="text-info"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 overflow-hidden ms-3">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Sidang Akhir</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="lulus">{{ $mahasiswaSidang->count() }}</a></h4>
                                    <form action="/detail/sidang-akhir" target="_blank" method="post">
                                        @csrf
                                        <input type="hidden" name="card" value="Sidang Akhir">
                                        <input type="hidden" name="key" value="prodi">
                                        <input type="hidden" name="prodi" value="{{ Auth::user()->dosen->kaprodi->prodi_kode }}">
                                        <button type="submit" class="btn btn-sm btn-soft-info fs-12" style="outline: none; box-shadow: none;">
                                            Lihat Detail
                                        </button>                                        
                                    </form>
                                </div>
                                <p class="text-muted text-truncate mb-0">{{ $tahunAktif->semester.' '.$tahunAktif->name }}</p>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->
        </div><!-- end row -->
    </div><!-- end col -->
    <div class="col-xxl-12">
        <div class="row">
            <div class="col-xl-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-info text-info rounded-2 fs-2">
                                    <i class="text-info ri-file-edit-fill"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 overflow-hidden ms-3">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Pengajuan Judul</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="sedang">{{ $mahasiswaAjukanJudul->count('mhs_nim') }}</a></h4>
                                    <a href="/kaprodi/mahasiswa/pengajuan-judul" class="badge badge-soft-info fs-12">Lihat Pengajuan</a>
                                </div>
                                
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col -->

            {{-- <div class="col-xl-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-success text-success rounded-2 fs-2">
                                    <i class="text-success ri-checkbox-fill"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-medium text-muted mb-3">Perlu Finalisasi Seminar</p>
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="fs-4 flex-grow-1 mb-0"><a href="#" id="belum">0</a></h4>
                                    <a href="#" class="badge badge-soft-success fs-12">Lihat Seminar</a>
                                </div>
                            </div>
                        </div>
                    </div><!-- end card body -->
                </div>
            </div><!-- end col --> --}}
        </div><!-- end row -->
    </div><!-- end col -->
    {{-- <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div id="line_chart_dashed1" data-colors='["--vz-primary", "--vz-danger", "--vz-success"]' class="apex-charts" dir="ltr"></div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div> --}}
</div><!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    
});
</script>
@endsection
