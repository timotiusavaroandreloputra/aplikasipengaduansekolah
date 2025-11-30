@extends('layouts.backend.master')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-8">
        <div class="col-md-8">
            <div class="card shadow mb-4 my-5">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Laporan</h6>
                </div>

                <form action="{{ route('pelaporan.update', [$pelaporan->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">

                        <div class="form-group">

                             <div class="mb-4 mt-2">
                                <label for="nisn">nisn</label>
                                <select id="siswa_id" type="text" value="{{ $pelaporan->siswa->nisn }}" name="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror" >
                                <option value="">Pilih NISN</option>
                            @foreach (App\Models\Siswa::all() as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->nisn }}</option>
                            @endforeach

                                @error('siswa_id')
                                <span>{{ $message }}</span>
                                @enderror
                                </select>
                            </div>

                            <div class="mb-4 mt-2">
                                <label for="kategori">Kategori</label>
                                <select id="kategori_id" type="text" value="{{ $pelaporan->kategori->keterangan }}" name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror" >
                                <option value="">Pilih Kategori</option>
                            @foreach (App\Models\Kategori::all() as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->keterangan }}</option>
                            @endforeach

                                @error('kategori_id')
                                <span>{{ $message }}</span>
                                @enderror
                                </select>
                            </div>

                            <div class="mb-4 mt-2">
                                <label for="lokasi">Lokasi</label>
                                <input id="lokasi" type="text" value="{{ $pelaporan->lokasi }}" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" >

                                @error('lokasi')
                                <span>{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="keterangan">Keterangan</label>
                                <textarea id="keterangan" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" cols="30" rows="5">{{ $pelaporan->keterangan}}</textarea>

                                @error('keterangan')
                                <span>{{ $message }}</span>
                                @enderror
                            </div>

                           <!-- <div class="mb-4">
                                <label for="alamat">alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" cols="30" rows="5">{{ $siswa->alamat}}</textarea>

                                @error('alamat')
                                <span>{{ $message }}</span>
                                @enderror
                            </div>

                         <div class="mb-4">
                                <label>Foto</label>
                                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">

                                @error('foto')
                                <span>{{ $message }}</span>
                                @enderror
                            </div> -->

                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="reset" class="btn btn-danger">Reset</button>


                        </div>
                    </div>

                </form>
            </div>

        </div>
        @endsection