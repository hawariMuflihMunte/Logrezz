@extends('layouts.master')
@section('title') @lang('translation.dashboards') @endsection
@section('content')

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detail Seminar</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>Jenis Seminar</th>
                        <td>:</td>
                        <td>
                            @switch($jadwal->jenis_seminar)
                                @case('1')
                                    {{ 'Seminar Proposal' }}
                                    @break
                                @case('2')
                                    {{ 'Seminar Hasil' }}
                                    @break
                                @case('3')
                                    {{ 'Sidang Kolokium' }}
                                    @break
                            
                                @default
                                {{ 'Seminar Proposal' }}
                                @break
                            @endswitch
                        </td>
                    </tr>
                    <tr>
                        <th>Program Studi</th>
                        <td>:</td>
                        <td>{{ $jadwal->prodi->name }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>:</td>
                        <td>{{ $jadwal->prodi->jurusan->name }}</td>
                    </tr>
                    <tr>
                        <th>Fakultas</th>
                        <td>:</td>
                        <td>{{ $jadwal->prodi->fakultas->name }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Status Peserta Seminar</h4>
            </div>
            <div class="card-body">
                <table class="table table-wrap">
                    <tr>
                        <th>Peserta Belum Dinilai</th>
                        <td>:</td>
                        <td>
                            <a href="#" class="text-danger" id="belumNilai">0</a>
                        </td>
                    </tr>
                    <tr>
                        <th>Peserta Belum Finalisasi</th>
                        <td>:</td>
                        <td>
                            <a href="#" class="text-warning" id="belumFinal">0</a>
                        </td>
                    </tr>
                    <tr>
                        <th>Peserta Sudah Finalisasi</th>
                        <td>:</td>
                        <td>
                            <a href="#" class="text-success" id="sudahFinal">0</a>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1" id="judul-tabel">Data Peserta</h4>
                {{-- <a href="/import/dosen" class="btn btn-md btn-secondary float-end" style="margin-right: 4px">Import Dosen</a> --}}
                {{-- <a href="/jadwal-seminar/create" class="btn btn-md btn-primary float-end">Tambah Jadwal</a> --}}
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0" id="example">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Mahasiswa</th>
                                    <th scope="col">Program Studi</th>
                                    <th scope="col">Komisi Pembimbing</th>
                                    <th scope="col">Komisi Penguji</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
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
{{-- <script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script> --}}
<script>

    const getJumlah = () => {
        $.ajax({
            method: 'POST',
            url: '/getKondisiPeserta',
            data: {
                _token: '{{ csrf_token() }}',
                jadwal: {{ $jadwal->id }}
            },
            dataType: 'json',
            success: function (data) {
                // console.log(data.);
                // $('#beda').html(data.beda);
                $('#belumNilai').html(data.belumNilai);
                $('#belumFinal').html(data.belumFinal);
                $('#sudahFinal').html(data.sudahFinal);
                // if (data.belum === 0) {
                //     $('#tombol-selesai').removeAttr("disabled");
                // }
            }
        })
    }

    $(document).ready(function () {
        let table = new DataTable('#example',);
        
        getJumlah();
        const getData = (tombol = '') => {
            // console.log(tombol);
            
            $.ajax({
                method: 'POST',
                url: '/getPesertaByKondisi',
                data: {
                    _token: '{{ csrf_token() }}',
                    jadwal: {{ $jadwal->id }},
                    type: tombol
                },
                dataType: 'json',
                success: function (data) {
                    // console.log(data);
                    // const { data } = dosenData;
                    updateTabelMahasiswa(data);
                }
            });
        }
        // getData();
        const updateTabelMahasiswa = (data) => {
            table.clear();
            let no = 1;
            table.rows.add(data.map(item => {
                let actionButton = '';
                if (item.status === 'beda') {
                    actionButton = `<a href="/koordinator/detail-beda-penilaian/${item.id}" class="btn btn-sm btn-info">Detail</a>`;
                } else if (item.status === 'sudah') {
                    actionButton = `
                    <a href="/koordinator/detail-sudah-dinilai/${item.id}" class="btn btn-sm btn-info">Detail</a>
                    <button type="submit" class="btn btn-sm btn-success btn-confirm" data-id="${item.id}">Verifikasi/Finalisasi</button>
                    `;
                } 
                else if (item.status === 'belum') {
                    actionButton = `<a href="/koordinator/detail-belum-dinilai/${item.id}" class="btn btn-sm btn-info">Detail</a>`;
                }
            return [
                no++,
                `${item.name}<br>
                Nim : ${item.nim}
                `,
                item.prodi,
                item.pembimbing.length === 0 
                    ? 'Belum Memiliki Pembimbing' 
                    : item.pembimbing.join('<br>'),
                item.penguji.length === 0 
                    ? 'Belum Memiliki Penguji' 
                    : item.penguji.join('<br>'),
                actionButton
            ];
        }));
        table.draw();
        }
        // $('#beda').click(function() {
        //     $('#judul-tabel').html('Data Peserta Beda Status')
        //     getData('beda');
        // });
        $('#belumFinal').click(function() {
            $('#judul-tabel').html('Data Peserta Belum Finalisasi')
            getData('sudah');
        });
        $('#belumNilai').click(function() {
            $('#judul-tabel').html('Data Peserta Belum Dinilai')
            getData('belum');
        });
        $('#sudahFinal').click(function() {
            $('#judul-tabel').html('Data Peserta Sudah Finalisasi')
            getData('final');
        });
    })
</script>
<script>
    $(document).on('click', '.btn-confirm', function (e) {
    e.preventDefault();

    var button = $(this); // Tombol yang diklik
    
    var id = button.data('id'); // Ambil ID dari data-atribut tombol
    // console.log(id);

    // Tampilkan SweetAlert untuk konfirmasi
    Swal.fire({
        title: 'Apakah anda yakin?',
        text: "Finalisasi untuk peserta ini?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Finalisasi Peserta!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Jika user menekan tombol "Ya"
            $.ajax({
                url: '/koordinator/jadwal-seminar/finalisasi', // Ganti dengan URL tujuan di Laravel
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // Token CSRF untuk keamanan di Laravel
                    peserta: id,
                },
                success: function (response) {
                    // Jika berhasil, update tabel (misalnya menghapus row atau mengubah data)
                    // Update tabel atau element terkait
                    // getData('sudah');
                    button.closest('tr').remove(); // Menghapus baris dari tabel
                    
                    Swal.fire(
                        'Berhasil!',
                        'Peserta behasil di finalisasi.',
                        'success'
                    );
                    // console.log(getJumlah());
                    getJumlah();
                    
                },
                error: function (xhr) {
                    Swal.fire(
                        'Gagal!',
                        'Terjadi kesalahan, coba lagi.',
                        'error'
                    );
                }
            });
        }
        // getJumlah();
    });
});
</script>
{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
    // let table = new DataTable('#example',);
});
</script> --}}
@endsection
