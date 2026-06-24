@extends('layouts.master')
@section('title') Detail Dosen Pembimbing @endsection
@section('content')

<div class="row"> 
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Dosen</h4>
            </div><!-- end card header -->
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
                        <th>Program Studi</th>
                        <td>: </td>
                        <td>{{ $dosen->prodi->name }}</td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td>: </td>
                        <td>{{ $semester->semester.'/'.$semester->name }}</td>
                    </tr>
                    {{-- <tr>
                        <th>Jumlah Bayar</th>
                        <td>: </td>
                        <td>{{ $jumlah_bayar }} Mahasiswa </td>
                    </tr> --}}
                </table>
            </div>
        </div><!-- end card -->
    </div><!-- end col -->
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Mahasiswa</h4>
            </div><!-- end card header -->
            <div class="col-xl-12">
                <div class="card-body">
                    <div class="row ">
                        <div class="col-12">
                            <label for="form-label">Status Mahasiswa</label>
                            <select name="status_mahasiswa" id="status_mahasiswa" class="form-select">
                                <option value="1">Sudah Selesai</option>
                                <option value="0">Belum Selesai</option>
                                {{-- @foreach ($fakultas as $item)
                                <option value="{{ $item->kode }}">{{ $item->name }}</option>
                                @endforeach --}}
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Mahasiswa</th>
                                    {{-- <th scope="col">NAMA</th> --}}
                                    <th scope="col">Judul</th>
                                    <th scope="col">Proses</th>
                                    <th scope="col">Status Bimbingan</th>
                                    {{-- <th scope="col">STATUS</th> --}}
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script>
    $(document).ready(function () {
        let table = new DataTable('#example',);
        const getData = () => {
            $.ajax({
                method: 'POST',
                url: '/akademik/getListBimbingan',
                data: {
                    _token: '{{ csrf_token() }}',
                    statusMahasiswa: $('#status_mahasiswa').val(),
                    nidn: '{{ $dosen->nidn }}',
                    semester: {{ $semester->id }}
                },
                dataType: 'json',
                success: function (data) {
                    console.log(data);
                    // const { data } = data;
                    updateTabelMahasiswa(data);
                }
            });
        }
        getData();
        const updateTabelMahasiswa = (mahasiswa) => {
            table.clear();
            let no = 1;
            table.rows.add(mahasiswa.map(item => [
                no++,
                `${item.name}<br>
                NIM : ${item.nim}
                `,
                item.judul,
                item.proses,
                item.status_bimbingan
            ]));
        table.draw();
        }
        $('#status_mahasiswa').change(function() {
            // table.clear();
            getData();
        });
    })
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // let table = new DataTable('#example', );
    });

</script>
@endsection
