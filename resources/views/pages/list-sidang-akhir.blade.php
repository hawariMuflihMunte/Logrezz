@extends('layouts.master')
@section('title') List Sidang Akhir @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Sidang Akhir @role('Akademik Fakultas') {{ ucwords(auth()->user()->operator->fakultas->name) }} @endrole</h4>
            </div>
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
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Semester</th>
                                    <th scope="col">Jenis Seminar</th>
                                    <th scope="col">Tanggal Buka</th>
                                    <th scope="col">Tanggal Tutup</th>
                                    <th scope="col">Prodi</th>
                                    <th scope="col">Action</th>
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
            url: '/akademik/getDataSidang',
            data: {
                _token: '{{ csrf_token() }}',
                fakultas: $('#fakultas').val(),
                prodi: $('#prodi').val(),
                semester: $('#semester').val(),
            },
            dataType: 'json',
            success: function (data) {
                console.log(data);
                // const { data } = dosenData;
                updateTabelJadwal(data);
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

    const updateTabelJadwal = (data) => {
        table.clear();
        let no = 1;
        table.rows.add(data.map(item => [
            no++,
            item.semester,
            item.jenis,
            item.tgl_buka,
            item.tgl_tutup,
            item.prodi,
            `<a href="/akademik/detail-sidang-akhir/${item.jadwal}" class="btn btn-sm btn-info">Detail</a>`,
        ]));
        table.draw();
    }

    getProdi();

    $('#fakultas').change(function() {
        console.log($('#fakultas').val());
        
        $('#prodi').val('-');
        getProdi();
        getData();
    });

    $('#prodi').change(function() {
        getData();
    });

    $('#semester').change(function() {
        getData();
    });
})
</script>
@endsection
