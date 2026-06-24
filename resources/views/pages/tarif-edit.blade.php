@extends('layouts.master')
@section('title') Edit Tarif Pembimbing Penguji @endsection
@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Edit Data Tarif</h4>
                <a href="/akademik/tarif" class="btn btn-md btn-warning float-end">Tarif</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/akademik/tarif/{{ $tarif->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Pangkat/Golongan</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="pangkatgolongan_id" id="pangkatgolongan_id" class="form-select">
                                <option value="">Pilih.....</option>
                                @foreach ($pangkatGolongan as $item)
                                    <option value="{{ $item->id }}" @selected(old('pangkatgolongan_id',$tarif->pangkatgolongan_id)==$item->id)>{{ $item->pangkat.'/'.$item->golongan }}</option>
                                @endforeach
                            </select>
                            @error('pangkatgolongan_id')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Jabatan Fungsional</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="jabatan_id" id="jabatan_id" class="form-select">
                                <option value="">Pilih.....</option>
                                @foreach ($jabatan as $item)
                                    <option value="{{ $item->id }}" @selected(old('jabatan_id', $tarif->jabatan_id)==$item->id)>{{ $item->jabatan }}</option>
                                @endforeach
                            </select>
                            @error('jabatan_id')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tarif Pembimbing Utama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="tarif_pembimbing_utama" id="tarif-pembimbing-utama" value="{{ old('tarif_pembimbing_utama', $tarif->tarif_pembimbing_utama) }}" class="form-control">
                            @error('tarif_pembimbing_utama')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tarif Pembimbing Pendamping</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="tarif_pembimbing_pendamping" id="tarif-pembimbing-pendamping" value="{{ old('tarif_pembimbing_pendamping', $tarif->tarif_pembimbing_pendamping) }}" class="form-control">
                            @error('tarif_pembimbing_pendamping')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tarif Penguji I</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="tarif_penguji_1" id="tarif-penguji-1" value="{{ old('tarif_penguji_1', $tarif->tarif_penguji_1) }}" class="form-control">
                            @error('tarif_penguji_1')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Tarif Penguji II</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" name="tarif_penguji_2" id="tarif-penguji-2" value="{{ old('tarif_penguji_2', $tarif->tarif_penguji_2) }}" class="form-control">
                            @error('tarif_penguji_2')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-md btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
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

    function removeRupiahFormat($input) {
        return $input.val().replace(/\./g, ''); // Menghapus titik (.) dari format Rupiah
    }

    $(document).ready(function() {
        let pembimbingUtama = $('#tarif-pembimbing-utama');
        let pembimbingPendamping = $('#tarif-pembimbing-pendamping');
        let penguji1 = $('#tarif-penguji-1');
        let penguji2 = $('#tarif-penguji-2');
        // let $pendapatanAyah = $('#pendapatan-ayah');

        formatRupiah(pembimbingUtama);
        formatRupiah(pembimbingPendamping);
        formatRupiah(penguji1);
        formatRupiah(penguji2);
        // formatRupiah($pendapatanAyah);

        // Tambahkan event saat input berubah
        pembimbingUtama.on('input', function() {
            formatRupiah($(this));
        });
        pembimbingPendamping.on('input', function() {
            formatRupiah($(this));
        });
        penguji1.on('input', function() {
            formatRupiah($(this));
        });
        penguji2.on('input', function() {
            formatRupiah($(this));
        });

        // Event saat formulir disubmit
        $('form').on('submit', function() {
            $('#tarif-pembimbing-utama').val(removeRupiahFormat($('#tarif-pembimbing-utama')));
            $('#tarif-pembimbing-pendamping').val(removeRupiahFormat($('#tarif-pembimbing-pendamping')));
            $('#tarif-penguji-1').val(removeRupiahFormat($('#tarif-penguji-1')));
            $('#tarif-penguji-2').val(removeRupiahFormat($('#tarif-penguji-2')));
        });
    });
</script>
@endsection
