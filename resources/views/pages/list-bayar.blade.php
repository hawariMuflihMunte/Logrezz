@extends('layouts.master')
@section('title') Jumlah Bayar @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Filter Data</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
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
                        <div class="mb-3">
                            <label for="form-label">Program Studi</label>
                            <select name="prodi" id="prodi" class="form-select">
                                <option value="-">- Pilih Prodi -</option>
                            </select>
                        </div>
                        <div class="mb-3">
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
        </div><!-- end card -->
    </div><!-- end col -->
    <div class="col-xl-6">
        <div class="alert alert-info">
            <span class="ri-alert-fill"> </span>Informasi <br>
                Jika pada kolom pembayaran muncul tulisan <span class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</span>. Pastikan anda sudah melakukan langkah-langkah berikut <br>
                <ol style="font-weight: bold;">
                    <li>Jabatan Fungsional dan atau Pangkat Golongan Dosen belum ditentukan.</li>
                    <li>Tarif untuk Kombinasi Jabatan Fungsional dan Pangkat Golongan Dosen belum diset</li>
                </ol>
                Angka pembayaran akan muncul otomatis jika kedua langkah diatas sudah anda lakukan.
        </div>
    </div><!-- end col -->
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-xl-12">
                    <div class="card-body">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0 table-bordered" id="example">
                            <thead>
                                <tr>
                                    <th scope="col" rowspan="2">#</th>
                                    <th scope="col" rowspan="2">DOSEN</th>
                                    <th scope="col" colspan="2" style="text-align: center;">PEMBAYARAN</th>
                                    <th scope="col" rowspan="2">PRODI</th>
                                    <th scope="col" rowspan="2">Action</th>
                                </tr>
                                <tr>
                                    <th scope="col">PEMBIMBING</th>
                                    <th scope="col">PENGUJI</th>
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
        function formatRupiah($input) {
            // Hapus karakter selain angka
            var cleanValue = $input.val().replace(/\D/g, '');

            // Format nilai ke dalam format mata uang Rupiah
            // var formattedValue = formatNumberToRupiah(cleanValue);
            var formattedValue = cleanValue ? formatNumberToRupiah(cleanValue) : '';

            // Masukkan kembali nilai yang diformat ke dalam input
            $input.val(formattedValue);
        }

        function formatNumberToRupiah(number) {
            // Format angka ke dalam format Rupiah
            var reverse = number.toString().split('').reverse().join(''),
                ribuan = reverse.match(/\d{1,3}/g);
            ribuan = ribuan.join('.').split('').reverse().join('');
            return ribuan;
        }
        let table = new DataTable('#example',);
        const getData = () => {
            $.ajax({
                method: 'POST',
                url: '/akademik/getDosenListBayar',
                data: {
                    _token: '{{ csrf_token() }}',
                    fakultas: $('#fakultas').val(),
                    prodi: $('#prodi').val(),
                    semester: $('#semester').val(),
                },
                dataType: 'json',
                success: function (dosenData) {
                    console.log(dosenData);
                    // const { data } = dosenData;
                    updateTabelDosen(dosenData);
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
                `${item.name}<br>
                NIDN : ${item.nidn}`,
                `${item.pembimbing}`,
                `${item.penguji}`,
                item.prodi,
                `<a href="/akademik/detail-bayar/${item.semester}/${item.dosen}" class="btn btn-sm btn-info">Detail</a>`,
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
