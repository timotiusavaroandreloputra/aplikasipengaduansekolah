@extends('layouts.backend.master')

@section('content')
<div class="col-md-6 grid-margin stretch-card mx-auto" style="margin-top: 50px">
    <div class="card">
        <div class="card-body">
            Kategori : {{ $pelaporans->kategori->keterangan }} <br>
            Nama Siswa : {{ $pelaporans->siswa->nama }} <br>
            NISN : {{ $pelaporans->siswa->nisn }} <br>
            Alamat : {{ $pelaporans->siswa->alamat }} <br>
            Keterangan : {{ $pelaporans->keterangan }} <br>
            Lokasi : {{ $pelaporans->lokasi }} <br>
            Status:  @if(empty(App\Models\Aspirasi::where('pelaporan_id', $pelaporans->id)->latest()->first()->status)) 
                0
            @else
            <b>{{App\Models\Aspirasi::where('pelaporan_id', $pelaporans->id)->latest()->first()->status}}</b>
            @endif<br>
            @foreach(App\Models\Aspirasi::where('pelaporan_id', $pelaporans->id)->get() as $aspirasi)
<b>{{$aspirasi->created_at}} - {{$aspirasi->feedback}}</b><br>
@endforeach
            <a href="{{route('aspirasi.show',[$pelaporans->id])}}" class="btn btn-success">Aspirasi</a> 
        </div>
    </div>
</div>
@endsection