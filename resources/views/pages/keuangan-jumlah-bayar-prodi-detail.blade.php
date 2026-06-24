@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Dosen</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>NIDN</th>
                        <td>: </td>
                        <td>{{ $dosen->nidn }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>: </td>
                        <td>{{ $dosen->name }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas</th>
                        <td>: </td>
                        <td>{{ $dosen->fakultas->name }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan/Program Studi</th>
                        <td>: </td>
                        <td>{{ $dosen->prodi->name }}</td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td>: </td>
                        <td>{{ "{$semester->semester} {$semester->name}" }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Bayar</th>
                        <td>: </td>
                        <td>{{ $jumlahBayar }} Mahasiswa</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center">
                <div class="row">
                    <div class="col-12">
                        <label for="form-label"></label>
                        <select name="status_dosen" id="status_dosen" class="form-select">
                            <option value="0">Pembimbing</option>
                            <option value="1">Penguji</option>
                        </select>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h4 class="card-title mb-0 flex-grow-1">Data Mahasiswa</h4>
                    </div>
                </div>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">NIM</th>
                                    <th scope="col">Nama Mahasiswa</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Filled with jQuery --}}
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

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    $(document).ready(function () {
        let table = new DataTable('#example',);

        let currentSemesterValue = $('#semester').html();

        function getMahasiswaByDosen () {
            $.ajax({
                method: 'POST',
                url: '/keuangan/sudahBayar',
                data: {
                    _token: '{{ csrf_token() }}',
                    nidn: "{{ $dosen->nidn }}",
                    semester: "{{ $semester->id }}",
                    statusDosen: $('#status_dosen').val(),
                },
                dataType: 'json',
                success: function (dataMahasiswa) {
                    console.log(dataMahasiswa);
                    populateMahasiswaTable(dataMahasiswa);
                }
            });
        }

        getMahasiswaByDosen();

        function populateMahasiswaTable(data) {
            table.clear();
            table.rows.add(data.map(item => [
                item.nim,
                item.name,
                item.judul,
                item.status,
            ]));
            table.draw();
        }

        $('#status_dosen').change(function () {
            getMahasiswaByDosen();
        });
    });
</script>
@endsection
