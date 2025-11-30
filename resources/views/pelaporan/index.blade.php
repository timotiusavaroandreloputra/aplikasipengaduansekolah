@extends('layouts.backend.master')

@section('title')
Data Siswa
@endsection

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
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
        <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Pelaporan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">

                            <thead>
                                <tr align="center">
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr align="center">
                                <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>status</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>

                            <tbody>
                                @php 
                                $p=1;
                                @endphp

                                @foreach ($pelaporans as $pelaporan)
                                <tr>
                                    <th scope="row">{{$p++}}</th>
                                    <td>{{$pelaporan->siswa->nama}}</td>
                                    <td>{{$pelaporan->kategori->keterangan}}</td>
                                    <td>{{$pelaporan->lokasi}}</td>
                                    <td>{{$pelaporan->keterangan}}</td>
                                    <td> @if(empty(App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status)) 
                0
            @else
            <b>{{App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status}}</b>
            @endif</td>
            <td align="center"><a href="{{route('pelaporan.edit',[$pelaporan->id])}}" class="btn btn-warning">Edit</a>
                                         <a href="{{route('pelaporan.show',[$pelaporan->id])}}" class="btn btn-success">Detail</a> 
                                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModal{{ $pelaporan->id }}">
                                            {{-- <i class="fas fa-trash text-danger"></i> --}}
                                            Delete
                                        </button>         
                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal{{ $pelaporan->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('pelaporan.destroy', [$pelaporan->id]) }}" method="post">
                                                    @csrf
                                                    {{ method_field('DELETE') }}
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Delete</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Apakah Anda Yakin ?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                                                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection

