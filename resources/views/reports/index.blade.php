@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
@endsection

@section('content')
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <div class="box box-primary">
                        <div class="box-header"  style="background: #3c8dbc;padding: 3px;">
                            <h3 class="box-title" style="color: white">Basic</h3>
                        </div>
                        <div class="box-body">
                            <table border="0" width="100%" cellspacing="0" cellpadding="4" class="tab-content">
                                <tbody>
                                <tr bgcolor="white">
                                    <td width="198" height="32" ><a href="{{url('activity_report')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Activity Report</a></td>
                                    <td width="198" height="32" ><a href="{{url('campaign_summary')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Campaign Summary</a></td>
                                    <td width="198" height="32" ><a href="{{url('lead_report')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Lead Report</a></td>
                                    <td width="198" height="32" ><a href="{{url('agent_session')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Session Report</a></td>
                                    <td width="198" height="32" ><a href="{{url('sms_report')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;SMSSuite SMS Report</a></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{--<div class="box box-primary">--}}
                        {{--<div class="box-header"  style="background: #3c8dbc;padding: 3px;">--}}
                            {{--<h3 class="box-title" style="color: white">Advance</h3>--}}
                        {{--</div>--}}
                        {{--<div class="box-body">--}}
                            {{--<table border="0" width="100%" cellspacing="0" cellpadding="4" class="tab-content">--}}
                                {{--<tbody>--}}

                                {{--<tr bgcolor="white">--}}
                                    {{--<td width="198" height="32" ><a href="{{url('half_hourly')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Half Hourly Report</a></td>--}}
                                    {{--<td width="198" height="32" ><a href="{{url('agent_session')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Session Report</a></td>--}}
                                    {{--<td width="198" height="32" ><a href="{{url('sms_report')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;SMS Report</a></td>--}}
                                    {{--<td width="198" height="32" ><a href="{{url('tsf_sla')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;TSF SLA</a></td>--}}
                                {{--</tr>--}}

                                {{--</tbody>--}}
                            {{--</table>--}}
                        {{--</div>--}}
                    {{--</div>--}}

                    {{--<div class="box box-primary">--}}
                        {{--<div class="box-header"  style="background: #3c8dbc;padding: 3px;">--}}
                            {{--<h3 class="box-title" style="color: white">Customize</h3>--}}
                        {{--</div>--}}
                        {{--<div class="box-body">--}}
                            {{--<table border="0" width="100%" cellspacing="0" cellpadding="4" class="tab-content">--}}
                                {{--<tbody>--}}

                                {{--<tr bgcolor="white">--}}
                                    {{--<td width="198" height="32" ><a href="{{url('billing_cdr_report')}}"><span><i class="fa fa-angle-right"></i></span>&nbsp;Billing CDR Report</a></td>--}}
                                {{--</tr>--}}

                                {{--</tbody>--}}
                            {{--</table>--}}
                        {{--</div>--}}
                    {{--</div>--}}

                </div>
            </div>
        </div>
@endsection

@section('footer_scripts')
@endsection
