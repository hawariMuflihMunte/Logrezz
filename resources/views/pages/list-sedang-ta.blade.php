@extends('layouts.master')
@section('title') Mahasiswa Sedang TA @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Mahasiswa Sedang Tugas Akhir @role('Akademik Fakultas') {{ ucwords(auth()->user()->operator->fakultas->name) }} @endrole</h4>
            </div><!-- end card header -->
            {{-- <div class="card-header align-items-center d-flex"> --}}
                <div class="col-xl-12">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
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
                            <div class="col-6">
                                <label for="form-label">Program Studi</label>
                                <select name="prodi" id="prodi" class="form-select">
                                    <option value="-">- Pilih Prodi -</option>
                                </select>
                            </div>
                            
                        </div>
                    </div>
                </div>
            {{-- </div> --}}
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Mahasiswa</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Komisi Pembimbing</th>
                                    <th scope="col">Komisi Penguji</th>
                                    <th scope="col">Status Terakhir</th>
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
    $(document).ready(function() {
        console.log($('#fakultas').val());
        console.log($('#prodi').val());
        let table = new DataTable('#example', );
        const getData = () => {
            $.ajax({
                method: 'POST', 
                url: '/akademik/getMahasiswaTa',
                data: {
                    _token: '{{ csrf_token() }}',
                    fakultas: $('#fakultas').val(),
                    prodi: $('#prodi').val()
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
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
                    fakultas: $('#fakultas').val()
                },
                dataType: 'json',
                success: function(data) {
                    // $('.input-prodi').html(data);
                    var html = '';
                    var html = '<option value="-">- Pilih Prodi -</option>';
                    var i;
                    for (i = 0; i < data.length; i++) {
                        html += '<option value="' + data[i].kode + '">' + data[i].name + '</option>';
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
                `${item.name}<br>
                NIM : ${item.nim}
                `,
                item.judul,
                item.pembimbing.length === 0 
                    ? 'Belum Memiliki Pembimbing' 
                    : item.pembimbing.join('<br>'),
                item.penguji.length === 0 
                    ? 'Belum Memiliki Penguji' 
                    : item.penguji.join('<br>'),
                item.proses,
                `<a href="/akademik/detail-sedang-ta/${item.slug}" class="btn btn-sm btn-info">Detail</a>`,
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
    })
</script>
@endsection
