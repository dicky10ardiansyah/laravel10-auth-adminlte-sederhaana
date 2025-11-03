@extends('templates.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <!-- Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Registration Settings</h3>
                </div>
                <div class="card-body">
                    @if(session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                    @endif

                    <p>Current registration status:
                        @if($registrationEnabled)
                        <span class="badge badge-success">Enabled</span>
                        @else
                        <span class="badge badge-danger">Disabled</span>
                        @endif
                    </p>

                    <form action="{{ route('settings.toggleRegistration') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="{{ $registrationEnabled ? 0 : 1 }}">
                        <button type="submit" class="btn {{ $registrationEnabled ? 'btn-danger' : 'btn-success' }}">
                            {{ $registrationEnabled ? 'Disable Registration' : 'Enable Registration' }}
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
@endsection