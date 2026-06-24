@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center">
                <div class="row">
                    <div class="col-4">
                        <label for="form-label">Fakultas</label>
                        <select name="fakultas" id="fakultas" class="form-select">
                            <option value="-">- Pilih Fakultas -</option>
                            @foreach ($fakultas as $item)
                                <option value="{{ $item->kode }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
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
                            @foreach ($tahunAkademik as $item)
                                <option value="{{ $item->id }}">{{ "{$item->semester} {$item->name}" }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h4 class="card-title mb-0 flex-grow-1">List Jumlah Bayar Program Studi</h4>
                    </div>
                </div>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">NIDN</th>
                                    <th scope="col">Nama Dosen</th>
                                    <th scope="col">Jumlah Bayar</th>
                                    <th scope="col">Prodi</th>
                                    <th scope="col">Aksi</th>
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

        $('#semesterData').val($('#semester').val());

        function getDataProdiByFakultas (fakultasKode) {
            $.ajax({
                method: 'GET',
                url: `/data-prodi-fakultas?kode=${fakultasKode}`,
                data: {
                    _token: '{{ csrf_token() }}',
                },
                dataType: 'json',
                success: function (dataProdi) {
                    populateProdiOptions(dataProdi);
                }
            });
        }

        function getDosen() {
            $.ajax({
                method: 'POST',
                url: `/dosen/getDosen`,
                data: {
                    _token: '{{ csrf_token() }}',
                    fakultas: $('#fakultas').val(),
                    prodi: $('#prodi').val(),
                },
                dataType: 'json',
                success: function (dataDosen) {
                    console.log(dataDosen);
                    populateDosenTable(dataDosen);
                }
            });
        }

        const getMahasiswaByDosen = () => {
            $.ajax({
                method: 'POST',
                url: '/keuangan/belumBayar',
                data: {
                    _token: '{{ csrf_token() }}',
                    nidn: $('#nidn').val(),
                    statusDosen: $('#status_dosen').val(),
                },
                dataType: 'json',
                success: function (dosenData) {
                    console.log(dosenData);
                    // const { data } = dosenData;
                    updateTabelDosen(dosenData);
                }
            });
        }

        function populateProdiOptions(data) {
            data.forEach(prodi => {
                const option = $('<option>', {
                    value: prodi.kode,
                    text: prodi.name,
                });
                $('#prodi').append(option);
            });
        }

        function populateDosenTable(data) {
            table.clear();
            table.rows.add(data.map(item => [
                item.nidn,
                item.name,
                `${item.jumlahBayar} Mahasiswa`,
                item.prodi,
                `<form action="/monev/jumlah-bayar-prodi/${item.slug}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="semesterData" id="semesterData-${item.nidn}" value="${$('#semester').val()}" />
                    <button type="submit" class="btn btn-sm btn-info">Detail</button>
                </form>`,
            ]));
            table.draw();
        }

        getDosen();

        $('#fakultas').change(function () {
            let fakultasKode = $(this).val();
    
            if (fakultasKode != '-') {
                getDataProdiByFakultas(fakultasKode);
                getDosen();
            } else {
                $('#prodi').empty();

                const option = $('<option>', {
                    value: '-',
                    text: '- Pilih Prodi -',
                });
                $('#prodi').append(option);
                getDosen();
            }
        });

        $('#prodi').change(function () {
            getDosen();
        });

        $('#semester').change(function () {
            $('#semesterData').val($('#semester').val());
        });
    });
</script>
@endsection
