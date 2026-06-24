@extends('layouts.master')
@section('title') List Dosen Pembimbing @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Dosen Pembimbing @role('Akademik Fakultas') {{ ucwords(auth()->user()->operator->fakultas->name) }} @endrole</h4>
            </div><!-- end card header -->
            <div class="col-xl-12">
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            @role('Akademik Fakultas')
                            <label for="form-label">Fakultas</label>
                            <select name="fakultas" id="fakultas" class="form-select">
                                <option value="-" disabled>- Pilih Fakultas -</option>
                                @foreach ($fakultas as $item)
                                    <option value="{{ $item->kode }}" @selected(auth()->user()->operator->fakultas->kode == $item->kode) @disabled(!(auth()->user()->operator->fakultas->kode == $item->kode))>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @endrole

                            @role('Akademik')
                            <label for="form-label">Fakultas</label>
                            <select name="fakultas" id="fakultas" class="form-select">
                                <option value="-" selected disabled>- Pilih Fakultas -</option>
                                @foreach ($fakultas as $item)
                                    <option value="{{ $item->kode }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @endrole
                        </div> 
                        <div class="col-4">
                            <label for="form-label">Program Studi</label>
                            <select name="prodi" id="prodi" class="form-select">
                                <option value="-">- Pilih Prodi -</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label for="form-label">Semester</label>
                            <select name="semester" id="semester" class="form-select">
                                {{-- <option value="">- Pilih Semester -</option> --}}
                                @foreach ($semester as $item)
                                <option value="{{ $item->id }}">{{ $item->semester.' '.$item->name }}</option>
                                @endforeach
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
                                    <th scope="col">NIDN</th>
                                    <th scope="col">Nama Dosen</th>
                                    <th scope="col">Jumlah Bimbingan
                                                <br>Belum Selesai
                                    </th>
                                    <th scope="col">Jumlah Bimbingan
                                                <br>Selesai
                                    </th>
                                    <th scope="col">Program Studi</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            {{-- <tbody>
                                @foreach ($dosen as $key)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $key->nidn }}</td>
                                        <td>{{ $key->name }}</td>
                                        <td>{{ $key->pembimbing->where('status', 0)->count() }} Mahasiswa</td>
                                        <td>{{ $key->pembimbing->where('status', 1)->count() }} Mahasiswa</td>
                                        <td>{{ $key->prodi->name }}</td>
                                        <td>
                                            <a href="/akademik/detail-dospem" class="btn btn-sm btn-info m-1">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody> --}}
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
    document.addEventListener('DOMContentLoaded', function() {
        let table = new DataTable('#example', );
    });

</script>
<script>
$(document).ready(function () {
    let table = new DataTable('#example',);

    const getData = () => {
        $.ajax({
            method: 'POST',
            url: '/akademik/getListDospem',
            data: {
                _token: '{{ csrf_token() }}',
                fakultas: $('#fakultas').val(),
                prodi: $('#prodi').val(),
                semester: $('#semester').val(),
            },
            dataType: 'json',
            success: function (data) {
                // console.log(data);
                // console.log($('#semester').val());
                
                // const { data } = dosenData;
                updateTabelDosen(data);
            }
        });
    }

    getData();

    const getProdi = () => {
        $.ajax({
            method: 'POST',
            url: '/prodi/getProdi',
            data: {
                _token: "{{ csrf_token() }}",
                fakultas: $('#fakultas').val(),
            },
            dataType : 'json',
            success: function(data) {
                // $('.input-prodi').html(data);
                var html = '';
                var html = '<option value="-">- Pilih Prodi -</option>';
                var i;
                for(i=0; i<data.length; i++){
                    html += '<option value="'+data[i].kode+'">'+data[i].name+'</option>';
                }
                $('#prodi').html(html);
                }
        });
    }

    const updateTabelDosen = (dataDosen) => {
        table.clear();
        let no = 1;
        table.rows.add(dataDosen.map(item => [
            no++,
            item.nidn,
            item.name,
            `${item.belumSelesai} Mahasiswa`,
            `${item.sudahSelesai} Mahasiswa`,
            item.prodi,
            `<a href="/akademik/detail-dospem/${item.semester}/${item.dosen}" class="btn btn-sm btn-info">Detail</a>`,
        ]));
        table.draw();
    }

    getProdi();

    $('#fakultas').change(function() {
        // console.log($('#fakultas').val());

        $('#prodi').val('-');
        getProdi();
        getData();
    });

    $('#prodi').change(function() {
        // console.log($('#prodi').val());
        getData();
    });

    $('#semester').change(function() {
        getData();
    });
})
</script>
@endsection
