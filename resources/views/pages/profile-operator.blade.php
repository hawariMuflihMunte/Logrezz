
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Profile</h4>
                <a href="javascript:history.back()" class="btn btn-md btn-info float-end">Kembali</a>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="/profile/{{ $profileData->slug }}/{{ $role }}" method="post">
                    @csrf
                    @method('put')
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="nip" class="form-label">NIP</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="NIP" name="nip" value="{{ $profileData->nip }}" readonly>
                            @error('nip')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="name" class="form-label">Nama</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nama" name="name" value="{{ $profileData->name }}">
                            @error('name')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="Nomor HP" name="no_hp" value="{{ $profileData->no_hp }}">
                            @error('no_hp')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="email" class="form-label">E-mail</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" placeholder="E-mail" name="email" value="{{ $profileData->email }}">
                            @error('email')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="firstNameinput" class="form-label">Jurusan</label>
                        </div>
                        <div class="col-lg-9">
                            <select name="jurusan_kode" id="jurusan" class="form-select">
                                <option value="">Pilih...</option>
                                @foreach ($jurusan as $j)
                                    <option value="{{ $j->kode }}" @selected($profileData->jurusan_kode == $j->kode)>{{ $j->name }}</option>
                                @endforeach
                                <option value="77" @selected($profileData->jurusan_kode == '77')>Akademik Fakultas</option>
                                <option value="99" @selected($profileData->jurusan_kode == '99')>Keuangan</option>
                                <option value="88" @selected($profileData->jurusan_kode == '88')>Akademik</option>
                            </select>
                            @error('jurusan_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="fakultas" class="form-label">Fakultas</label>
                        </div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control" id="fakultas_nama" name="fakultas_nama" value="{{ $profileData->fakultas->name ?? '-'}}" readonly>
                            <input type="hidden" class="form-control" id="fakultas_kode" name="fakultas_kode" value="{{ $profileData->fakultas->kode ?? '-'}}">
                            <select name="operator_fakultas_kode" id="operator_fakultas_kode" class="form-select d-none">
                                <option value="" disabled>- Pilih Fakultas -</option>
                                @foreach ($fakultas as $f)
                                    <option value="{{ $f->kode }}" @selected($profileData->fakultas_kode == $f->kode)>{{ $f->name }}</option>
                                @endforeach
                            </select>
                            @error('fakultas_kode')
                                <small class="text text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalUpdate">Ubah</button>
                    </div>
                    <div id="modalUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalUpdateLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalUpdateLabel">Ubah Data ?</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <h5 class="fs-15">
                                        Apakah kamu yakin ingin memperbarui profil ini?
                                    </h5>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning">Ya</button>
                                </div>
                            </div>
                        </div>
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
    const jurusan = document.querySelector('#jurusan');
    const kodeFakultas = document.querySelector('#fakultas_kode');
    const namaFakultas = document.querySelector('#fakultas_nama');
    const kodeFakultasOperator = document.querySelector('#operator_fakultas_kode');

    if (jurusan.value == '77') {
        namaFakultas.classList.add('d-none');
        kodeFakultasOperator.classList.remove('d-none');

        kodeFakultas.value = "{{ $profileData->fakultas_kode }}";
    }

    kodeFakultasOperator.addEventListener('change', function() {
        kodeFakultas.value = kodeFakultasOperator.value;
        namaFakultas.value = kodeFakultasOperator.options[kodeFakultasOperator.selectedIndex].text;
    });

    jurusan.addEventListener('change', function() {
        if (!(jurusan.value == '77' || jurusan.value == '88' || jurusan.value == '99')) {
            if (!kodeFakultasOperator.classList.contains('d-none')) {
                kodeFakultasOperator.selectedIndex = 0;
                namaFakultas.classList.remove('d-none');
                kodeFakultasOperator.classList.add('d-none');
            }

            fetch('/dataJurusan?kode=' + jurusan.value)
                .then(response => response.json())
                .then(data => {
                    if (data.fakultas_kode && data.fakultas_nama) {
                        kodeFakultas.value = data.fakultas_kode;
                        namaFakultas.value = data.fakultas_nama;
                    } else {
                        console.error('Data yang diterima tidak lengkap:', data);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        if (jurusan.value == '77') {
            if (kodeFakultasOperator.classList.contains('d-none')) {
                kodeFakultasOperator.selectedIndex = 0;
            }

            namaFakultas.classList.add('d-none');
            kodeFakultasOperator.classList.remove('d-none');
        }

        if (jurusan.value == '88') {
            if (!kodeFakultasOperator.classList.contains('d-none')) {
                kodeFakultasOperator.selectedIndex = 0;
                namaFakultas.classList.remove('d-none');
                kodeFakultasOperator.classList.add('d-none');
            }

            kodeFakultas.value = '88';
            namaFakultas.value = 'Akademik';
        }

        if (jurusan.value == '99') {
            if (!kodeFakultasOperator.classList.contains('d-none')) {
                kodeFakultasOperator.selectedIndex = 0;
                namaFakultas.classList.remove('d-none');
                kodeFakultasOperator.classList.add('d-none');
            }

            kodeFakultas.value = '99';
            namaFakultas.value = 'Keuangan';
        }
    });
</script>
