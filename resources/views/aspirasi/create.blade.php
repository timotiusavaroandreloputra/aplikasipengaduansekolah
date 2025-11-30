@extends('layouts.backend.master')

@section('content')

<div class="row justify-content-center">
        @if (Session::has('message-create'))
        <div class="alert alert-success">
            {{ Session::get('message-create') }}
        </div>
        @endif
        @if (Session::has('message-update'))
        <div class="alert alert-warning">
            {{ Session::get('message-update') }}
        </div>
        @endif
        @if (Session::has('message-delete'))
        <div class="alert alert-danger">
            {{ Session::get('message-delete') }}
        </div>
        @endif
    </div>
<div class="container">
    <div class="row justify-content-center mt-8">
        <div class="col-md-8">
            <div class="card shadow mb-4 my-5">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Buat Tanggapan</h6>
                </div>

                <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="mb-4 mt-5">
                        <input type="hidden" name="pelaporan_id" id="inputPelaporanID" class="form-control" value="{{$pelaporans->id}}" required readonly>
                        </div>

                        <div class="mb-4">
                        <label for="inputStatus" class="form-label">Status</label>
        <select name="status" id="inputStatus" class="form-select" required>
            <option selected>Pilih Status</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
        </select>
                        </div>

                            <div class="mb-4 mt-5">
                            <label for="inputFeedback" class="form-label">Feedback</label>
        <textarea type="text" name="feedback" class="form-control" id="inputFeedback" placeholder="Feedback..." style="height:100px" required></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="keterangan">Keterangan</label>
                                <input name="keterangan" type="text" class="form-control @error('keterangan') is-invalid @enderror" cols="30" rows="5"></textarea>

                                @error('keterangan')
                                <span>{{ $message }}</span>
                                @enderror
                            </div>

                            <!--<div class="mb-4">
                                <label for="alamat">alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" cols="30" rows="5"></textarea>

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
                        
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection