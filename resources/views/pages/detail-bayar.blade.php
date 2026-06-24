@extends('layouts.master')
@section('title') Detail Pembayaran Dosen @endsection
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
                    <tr>
                        <th>Jumlah Bayar</th>
                        <td>: </td>
                        <td>
                            @if ($jumlahBayar == 'belum-set')
                            <div class="text-danger"><span class="ri-alert-fill"> </span>Tidak Dapat dihitung</div>
                            @else
                                {{ $jumlahBayar }}
                            @endif
                        </td>
                    </tr>
                </table>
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
                <h4 class="card-title mb-0 flex-grow-1">List Mahasiswa</h4>
                <button type="button" id="mass-update-btn" class="btn btn-md btn-success">Verifikasi</button>
            </div><!-- end card header -->
            {{-- <div class="card-header align-items-center d-flex"> --}}
                <div class="col-xl-12">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <label for="form-label">Pembimbing/Penguji</label>
                                <select name="status_dosen" id="status_dosen" class="form-select">
                                    <option value="0">Pembimbing</option>
                                    <option value="1">Penguji</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            <form id="mass-update-form" method="POST">
            @csrf
            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-wrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th scope="col">#</th>
                                    <th scope="col">Mahasiswa</th>
                                    {{-- <th scope="col"></th> --}}
                                    <th scope="col">Judul</th>
                                    <th scope="col">Status</th>
                                    {{-- <th scope="col">Verifikasi</th> --}}
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div><!-- end card-body -->
            </form>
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
                url: '/akademik/getMahasiswaListBayar',
                data: {
                    _token: '{{ csrf_token() }}',
                    semester: {{ $semester->id }},
                    nidn : '{{ $dosen->nidn }}',
                    status_dosen: $('#status_dosen').val()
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
                `<td><input type="checkbox" class="select-item" name="ids[]" id="nim_mhs" value="'${item.nim}'"></td>`,
                no++,
                `${item.name}<br>
                NIM : ${item.nim}
                `,
                item.judul,
                item.status,
                // `<a href="/akademik/verifikasi/${item.nidn}/${item.nim}" class="btn btn-sm btn-success">Verifikasi</a>`,
            ]));
        table.draw();
        }
        $('#status_dosen').change(function() {
            console.log($('#status_dosen').val());
            
            // $('#prodi').val('-');
            // getProdi();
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
                    url: '/akademik/verifikasi-bayar',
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
                    error: function(xhr) {
                        // Menangkap pesan error dari server
                        let errorMessage = 'Terjadi kesalahan, coba lagi.';
                        
                        // Jika ada respons JSON dengan pesan error
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire(
                            'Gagal!',
                            errorMessage, // Menampilkan pesan error dari server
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // let table = new DataTable('#example', );
    });

</script>
@endsection
