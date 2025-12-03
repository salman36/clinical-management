@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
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
    <style>
    .faq-question{
        background-color: #d9edf7;
        text-decoration: none;
    }
    .faq-question:hover, .faq-question:visited, .faq-question:link{
        text-decoration: none;
    }
</style>

 <div class="panel panel-info">
    <div class="panel-body">
        <ul class="nav nav-tabs">
            <?php
            $active = 'active';
//            dd($faqs);
            $tabs_array = array_keys($faqs);

            foreach ($tabs_array as $tab) {
                echo '<li class=" ' . $active . ' "><a data-toggle="tab" href="#' . string_to_slug($tab) . '">' . $tab . '</a></li>';
                $active = '';
            }
            ?>
        </ul>

        <div class="tab-content" style="padding: 10px 0;">
            <?php  $applicationPath = asset('faqs-docs')
            ?>
            <?php

            $active = 'active';
            foreach ($tabs_array as $tab) {

                $in = 'in';
                $expanded = 'true';
                echo '<div id="' . string_to_slug($tab) . '" class="tab-pane ' . $active . '">';
                echo '<div class="panel-group" id="accordion_' . string_to_slug($tab) . '" role="tablist" aria-multiselectable="false">';
                $active = '';
                foreach ($faqs[$tab] as $questions) {
                    $content = str_replace("../../faqs-docs/",$applicationPath."/", stripslashes($questions['answer']));
                    $content = str_replace("../http", "http", $content);

                    echo '<div class="panel panel-default">
        <a class="faq-question" role="button" data-toggle="collapse" data-parent="#accordion_' . string_to_slug($tab) . '" href="#' . string_to_slug($tab) . "_" . $questions['id'] . '"
                   aria-expanded="" aria-controls="' . string_to_slug($tab) . "_" . $questions['id'] . '">
           <div class="panel-heading" role="tab" id="heading_' . string_to_slug($tab) . "_" . $questions['id'] . '">
            <h4 class="panel-title">
                ' . $questions['question'] . '
            </h4>
        </div>
        </a>
        <div id="' . string_to_slug($tab) . "_" . $questions['id'] . '" class="panel-collapse collapse ' . $in . '" role="tabpanel" aria-labelledby="heading_' . string_to_slug($tab) . "_" . $questions['id'] . '">
            <div class="panel-body question-detail">' .
                        $content
                        . '</div>
        </div>
    </div>';
                    $in = '';
                }
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>




@endsection

@section('footer_scripts')


@endsection