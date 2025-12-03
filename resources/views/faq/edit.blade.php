@extends('layouts.admin_template')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('faq_create'))
        <a href="{{ route("faq.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> FAQ</a>
    @endif
    @if(Auth::user()->can('faq_add_question'))
        <a href="{{ route("faq.addquestion") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Question</a>
    @endif
    @if(Auth::user()->can('faq_question_listing'))
        <a href="{{ route("faq.qlisting") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-list"></i> Question Listing</a>
    @endif
    @if(Auth::user()->can('faq_listing'))
        <a href="{{ route("faq.listing") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-list"></i> FAQ Listing</a>
    @endif
@endsection
<style>
    .ms-container{
        display: table !important;
        margin: 0 auto;
    }

</style>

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
    <form class="form-horizontal" method="post" action="{{ route('faq.update', $faq) }}">
        {{ csrf_field() }}
         {{ method_field('patch') }}

        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('full_name') ? ' has-error' : '' }} required-field">
                    <label for="title" class="col-md-4 control-label">Title</label>

                    <div class="col-md-8">
                        <input id="title" type="text" class="form-control" name="title" value="{{ old('title',$faq->name) }}"/>

                        @if ($errors->has('title'))
                            <span class="help-block">
                                <strong>{{ $errors->first('title') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
           <div class="col-md-6">
                <div class="form-group {{ $errors->has('skill') ? ' has-error' : '' }} required-field">
                    <label for="skill" class="col-md-4 control-label">Skill</label>

                    <div class="col-md-8">
                        <select multiple='multiple' name="skill[]" id="skill" size="10" class="form-control">
                            @if(count($skills)>0)
                                @foreach($skills as $skill)
                                    <?php

                                    $selectedSkill = old('skill',$faq->skill)!=""?old('skill',explode(",",$faq->skill)):[];
                                    $selected = "";
                                    if(is_array($selectedSkill) && in_array($skill->skill,$selectedSkill))
                                    {
                                         $selected  = "selected=selected";
                                    }
                                    ?>
                                    <option value="{{$skill->skill}}" {{$selected}}>{{$skill->skill}}</option>
                                @endforeach

                            @endif
                        </select>

                        @if ($errors->has('skill'))
                            <span class="help-block">
                                <strong>{{ $errors->first('skill') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
             <div class="col-md-6">
                <div class="form-group {{ $errors->has('employee_id') ? ' has-error' : '' }} required-field">
                    <label for="active" class="col-md-4 control-label">Active</label>

                    <div class="col-md-8">
                        <select name="active" id="active" class="form-control">
                            <option value="Y" @if(old("active",$faq->skill)=="Y") selected @endif>Yes</option>
                            <option value="N" @if(old("active",$faq->skill)=="N") selected @endif>No</option>
                        </select>

                        @if ($errors->has('active'))
                            <span class="help-block">
                                <strong>{{ $errors->first('active') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="btn-toolbar">
                <a href="{{ URL::previous() }}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i> Cancel</a>
                <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>
            </div>
        </div>
    </form>
@endsection

@section('footer_scripts')
    <script>
        $(document).ready(function () {
            $(function () {
                @if(old('super_admin') == 'on')
                    $('#super_admin').attr('checked', true);
                @endif
//                $('#skill').multiselect(
//                {
//                    afterMoveToRight: function($left, $right, $options){
//                        $($options).each(function(key,obj) {
//                            getSkills(obj.value,'','');
//                        });
//                    },
//                    afterMoveToLeft: function($left, $right, $options){
//                        $($options).each(function(key,obj) {
//                            remSkill(obj.value,'','');
//                        });
//                    },
//
//
//                });
                $("#skill").chosen();

            });


        });

    </script>
    <script type="text/javascript" src="{{ asset("multiselect-two-sides/dist/js/multiselect.js") }}"></script>
@endsection
