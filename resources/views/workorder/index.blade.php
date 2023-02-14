@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('public/assets/styles/vendor/datatables.min.css')}}">
@endsection

<div class="breadcrumb">
    <h1>{{ __('translate.Work_Order') }}</h1>
    <ul>
        <li><a href="/client_tasks">{{ __('translate.Work_Order') }}</a></li>
        <li>{{ __('translate.Work_Order') }}</li>
    </ul>
</div>

<div class="separator-breadcrumb border-top"></div>

<div class="row" id="section_client_Task_list">
    <div class="col-md-12">
        <div class="card text-left">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="ul-contact-list" class="display table data_datatable">
                        <thead>
                            <tr>
                                <th>{{ __('translate.Technician_Name') }}</th>
                                <th>{{ __('translate.Approval_Officer') }}</th>
                                <th>{{ __('translate.Type') }}</th>
                                <th>{{ __('translate.Nature') }}</th>
                                <th>{{ __('translate.Date') }}</th>
                                <th>{{ __('translate.Hour') }}</th>
                                <th>{{ __('translate.Status') }}</th>
                                <th>{{ __('translate.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order as $maintenance)
                            
                            <tr>
                                <td><strong>{{$maintenance->maintenanceTechnician->user->name}}</strong></td>
                                <td>By System</td>
                                <td>{{$maintenance->type}}</td>
                                <td>{{$maintenance->nature}}</td>
                                <td>{{$maintenance->date}}</td>
                                <td>{{$maintenance->hour}}</td>
                                <td>
                                    @switch($maintenance->status)

                                        @case(0) pending @break
                                        @case(1) In progress @break
                                        @case(2) processed @break
                                        @case(3) canceled @break
                                        @default N/A @break
                                    @endswitch
                                </td>
                                <td></td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Add & Task Client -->        
    </div>
</div>

@endsection

@section('page-js')

<script src="{{asset('public/assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('public/assets/js/datatables.script.js')}}"></script>
<script src="{{asset('public/assets/js/vendor/vuejs-datepicker/vuejs-datepicker.min.js')}}"></script>

<script type="text/javascript">
    $(function () {
      "use strict";
      
        $('#ul-contact-list').DataTable( {
            "processing": true, // for show progress bar
            "responsive": true,
            dom: "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4'f><'col-sm-12 col-md-4'B>>rtip",
            buttons: [
                'csv', 'excel', 'pdf', 'print','colvis'
            ]
        });

    });
</script>
@endsection