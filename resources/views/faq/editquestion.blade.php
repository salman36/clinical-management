@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
    <script type="text/javascript" src="{{ asset("assets/tinymce/js/tinymce/tinymce.min.js") }}"></script>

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
@section('content')
    <div class="row">
        <div class="col-md-12">
                 @if (session('validSMS'))
                <div class="alert alert-success">
                    {{session('validSMS')}}
                </div>
            @endif
        </div>
        <div class="col-md-12">
                 @if (session('invalidSMS'))
                <div class="alert alert-danger">
                    {{session('invalidSMS')}}
                </div>
            @endif
        </div>
    </div>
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
    <form class="form-horizontal" method="post" action="{{ route('faq.update_question', $faqDetail->id) }}">
         {{ csrf_field() }}
        <input type="hidden" name="faq_detail_id" value="{{$faqDetail->id}}">
        <div class="row">
             <div class="col-md-12">
                <div class="form-group {{ $errors->has('faq') ? ' has-error' : '' }} required-field">
                    <label for="faq" class="col-md-2 control-label">Faq</label>

                    <div class="col-md-2">
                        <select name="faq" id="faq" class="form-control">
                            <option value="">Select</option>
                             @if(count($faqs)>0)
                                @foreach($faqs as $f)
                                     <?php
                                    $selected = "";
                                    if(old("faq",$faqDetail->faq_id)==$f->id)
                                    {
                                         $selected  = "selected=selected";
                                    }
                                    ?>
                                    <option value="{{$f->id}}" {{$selected}}>{{$f->name}}</option>
                                @endforeach
                             @endif

                        </select>

                        @if ($errors->has('faq'))
                            <span class="help-block">
                                <strong>{{ $errors->first('faq') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group {{ $errors->has('question') ? ' has-error' : '' }} required-field">
                    <label for="faq" class="col-md-2 control-label">Question</label>

                    <div class="col-md-10">
                        <input id="question" type="text" class="form-control" name="question" value="{{ old('question',$faqDetail->question) }}"/>

                        @if ($errors->has('question'))
                            <span class="help-block">
                                <strong>{{ $errors->first('question') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group {{ $errors->has('content') ? ' has-error' : '' }} required-field">
                    <label class="col-md-2 control-label">Answer</label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group {{ $errors->has('answer') ? ' has-error' : '' }} required-field">
                    <div class="col-md-12">
                        <textarea id="answer" cols="" name="answer" rows="" style="width:700px; height:150px;">{{old('answer',$faqDetail->answer)}}</textarea>
                        @if ($errors->has('answer'))
                            <span class="help-block">
                                <strong>{{ $errors->first('answer') }}</strong>
                            </span>
                        @endif
                    </div>

                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('active') ? ' has-error' : '' }} required-field">
                    <label for="active" class="col-md-4 control-label">Active</label>

                    <div class="col-md-8">
                        <select name="active" id="active" class="form-control">
                            <option value="Y" @if(old("active",$faqDetail->active)=="Y") selected @endif>Yes</option>
                            <option value="N" @if(old("active",$faqDetail->active)=="N") selected @endif>No</option>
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

       <script type="text/javascript">
        tinymce.init({
                    selector: "textarea",
                    theme: "modern",
                    remove_linebreaks : true,
                    force_p_newlines : false,
                    force_br_newlines : true,
                    forced_root_block: false,
                    apply_source_formatting : false,
                    plugins: [
                        "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                        "searchreplace wordcount visualblocks visualchars code fullscreen",
                        "insertdatetime media nonbreaking save table contextmenu directionality",
                        "emoticons template paste textcolor colorpicker textpattern jbimages"
                    ],
                    toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link jbimages",
                    toolbar2: "print preview media | forecolor backcolor emoticons",
                    image_advtab: true,
                    relative_url: false,
                    templates: [
                        {title: 'Test template 1', content: 'Test 1'},
                        {title: 'Test template 2', content: 'Test 2'}
                    ]
            });
    </script>


@endsection