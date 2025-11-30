@extends('layouts.backend.master')

@section('content')
<main id="main" class="main">

<div class="pagetitle">
  <h1>Aspirasi Table</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
      <li class="breadcrumb-item active">Aspirasi</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

@if(Session::has('message'))
<div class="alert alert-primary alert-dismissible fade show" role="alert">
  {{Session::get('message')}}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Aspirasi</h5>

        <!-- Table with stripped rows -->
        <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Pelaporan ID</th>
                <th scope="col">Status</th>
                <th scope="col">Feedback</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @if(count($aspirasis)>0)
            @foreach($aspirasis as $key=>$aspirasi)
            <tr>
                <th scope="row">{{$key+1}}</th>
                <td>{{$aspirasi->pelaporan_id}}</td>
                <td>{{$aspirasi->status}}</td>
                <td>{{$aspirasi->feedback}}</td>
                <td>

                    <!-- Basic Modal -->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#basicModal{{$aspirasi->id}}">
                        <i class="bi bi-trash"></i>
                    </button>
                    <div class="modal fade" id="basicModal{{$aspirasi->id}}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{route('aspirasi.destroy',[$aspirasi->id])}}" method="post">
                                @csrf
                                {{method_field('DELETE')}}
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Aspirasi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Apakah Anda Yakin ?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                        </div>
                            </form>
                        </div>
                    </div><!-- End Basic Modal-->

                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
        </table>
        <!-- End Table with stripped rows -->

    </div>
</div>

</main><!-- End #main -->
@endsection