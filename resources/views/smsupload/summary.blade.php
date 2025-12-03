@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <form class="form-horizontal" method="post" onsubmit="return validation();" action="{{route("SmsSuite.upload")}}" enctype="multipart/form-data">
         {{ csrf_field() }}
        <div class="row">
            <div class="col-md-12">
                {!! $summary !!}
            </div>
        </div>
         <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Proceed</button>
    </form>
    <form action="{{ URL::previous() }}">
        <button type="submit" class="btn btn-danger pull-right" style="margin-right:10px;"><i class="fa fa-edit"></i> Edit</button>
    </form>






@endsection

@section('footer_scripts')



@endsection