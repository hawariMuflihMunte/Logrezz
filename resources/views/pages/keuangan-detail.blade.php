@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Dosen</h4>
                <form action="" class="float-end d-flex">
                    @csrf
                    <button type="button" class="btn btn-md btn-primary" id="mass-update-btn">Bayar</button>
                </form>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>NIDN</th>
                        <td>: </td>
                        <input type="hidden" name="nidn" id="nidn" value="{{ $dosen->nidn }}">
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
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center">
                <div class="row">
                    <div class="col-6">
                        <label for="form-label">Semester</label>
                        <select name="semester" id="semester" class="form-select">
                            @foreach ($tahunAkademik as $item)
                                <option value="{{ $item->id }}">{{ "{$item->semester} {$item->name}" }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="form-label">Status Dosen</label>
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
                                    <th scope="col">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th scope="col">Mahasiswa</th>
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
        const getData = () => {
            $.ajax({
                method: 'POST',
                url: '/keuangan/belumBayar',
                data: {
                    _token: '{{ csrf_token() }}',
                    nidn: $('#nidn').val(),
                    semester: $('#semester').val(),
                    statusDosen: $('#status_dosen').val(),
                },
                dataType: 'json',
                success: function (data) {
                    console.log(data);
                    updateTabelDosen(data);
                }
            });
        }

        getData();
        const updateTabelDosen = (data) => {
            table.clear();
            table.rows.add(data.map(item => [
                `<td><input type="checkbox" class="select-item" name="ids[]" id="nim_mhs" value="'${item.nim}'"></td>`,
                `${item.name}<br>
                NIM : ${item.nim}
                `,
                item.judul,
                item.status,
            ]));
            table.draw();
        }

        $('#semester').change(function() {
            console.log($('#semester').val());
            getData();
        });

        $('#status_dosen').change(function() {
            console.log($('#status_dosen').val());
            getData();
        });

        // Checkbox Select All
        $('#select-all').click(function() {
            $('.select-item').prop('checked', this.checked);
        });

        $('#mass-update-btn').click(function() {
            let selectedIds = [];
            $('.select-item:checked').each(function() {
                // selectedIds.push($(this).val());
                let value = $(this).val().replace(/'/g, "");  // Menghilangkan tanda petik
                selectedIds.push(value);
            });
            // console.log(selectedIds);
            // let statusDosen = $('#status_dosen').val();
            
            if (selectedIds.length > 0) {
                $.ajax({
                    url: '/keuangan/proses-bayar',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds,
                        // ids: $('#nim_mhs').val(),
                        nidn: '{{ $dosen->nidn }}',
                        status_dosen: $('#status_dosen').val()
                    },
                    success: function(response) {
                        // alert(response.message);
                        getData();
                    Swal.fire(
                        'Berhasil!',
                        'Data telah dikonfirmasi.',
                        'success'
                    );
                        // loadTableData(); // Reload tabel setelah update
                    },
                    error: function (xhr) {
                    Swal.fire(
                        'Gagal!',
                        'Terjadi kesalahan, coba lagi.',
                        'error'
                    );
                }
                });
            } else {
                // alert('Pilih setidaknya satu data!');
                Swal.fire(
                        'Gagal!',
                        'Pilih setidaknya satu data!',
                        'error'
                );
            }
        });
    })
</script>
@endsection
