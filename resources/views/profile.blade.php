@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <div class="row justify-content-center">
        <div class="p-5 bg-light rounded-3 border col-md-8 col-lg-5">
            <div class="mb-3 text-center">
                <i class="bi-person-circle fs-1"></i>
                <h4>My Profile</h4>
            </div>
            <hr>
            <div class="mb-3">
                <label class="form-label text-muted">Nama</label>
                <p class="fs-5 mb-0">{{ Auth::user()->name }}</p>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted">Email</label>
                <p class="fs-5 mb-0">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</div>
@endsection