@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <label for="form-label">Fakultas</label>
                        <select name="fakultas" id="fakultas" class="form-select">
                            <option value="-">- Pilih Fakultas -</option>
                            @foreach ($fakultas as $item)
                            <option value="{{ $item->kode }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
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
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">List Dosen</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">NIDN</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Fakultas</th>
                                    <th scope="col">Prodi</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel_dosen">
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
{{-- <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script> --}}
<script>
    $(document).ready(function () {
        let table = new DataTable('#example',);
        const getData = () => {
            $.ajax({
                method: 'POST',
                url: '/dosen/getDosen',
                data: {
                    _token: '{{ csrf_token() }}',
                    fakultas: $('#fakultas').val(),
                    prodi: $('#prodi').val(),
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
            table.rows.add(dataDosen.map(item => [
                item.nidn,
                item.name,
                item.fakultas,
                item.prodi,
                `<a href="/keuangan/${item.slug}" class="btn btn-sm btn-info">Detail</a>`,
            ]));
        table.draw();
        }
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
});
</script>
{{-- <script>
    const fakultas = document.querySelector('#fakultas');

    fakultas.addEventListener('change', function() {
        const fakultasKode = fakultas.value;
        if (fakultasKode) {
            fetch('/data-prodi-fakultas?kode=' + fakultasKode)
                .then(response => response.json())
                .then(data => {
                    prodi.innerHTML = '<option value="">- Pilih Prodi -</option>'; // Clear previous options
                    data.forEach(prodiItem => {
                        const option = document.createElement('option');
                        option.value = prodiItem.kode;
                        option.textContent = prodiItem.name;
                        prodi.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching Prodi data:', error));
        } else {
            prodi.innerHTML = '<option value="">Pilih...</option>'; // Reset options if no Fakultas selected
        }
    });
</script> --}}
@endsection
