@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('public/assets/styles/vendor/datatables.min.css')}}">
@endsection

<div class="breadcrumb">
    <h1>{{ __('translate.Maintenance_List') }}</h1>
    <ul>
        <li><a href="/client_tasks">{{ __('translate.Maintenance') }}</a></li>
        <li>{{ __('translate.Maintenance_List') }}</li>
    </ul>
</div>

<div class="separator-breadcrumb border-top"></div>

<div class="row" id="section_client_Task_list">
    <div class="col-md-12">
        <div class="card text-left">
            <div class="card-header text-right bg-transparent">
                <a class="btn btn-primary btn-md m-1" href="{{route('maintainance_create')}}"><i class="i-Add text-white mr-2"></i>
                    {{ __('translate.Create') }}</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="ul-contact-list" class="display table data_datatable">
                        <thead>
                            <tr>
                                <th>{{ __('translate.Technician_Name') }}</th>
                                <th>{{ __('translate.Date') }}</th>
                                <th>{{ __('translate.Hour') }}</th>
                                <th>{{ __('translate.Device') }}</th>
                                <th>{{ __('translate.Device_RegNo') }}</th>
                                <th>{{ __('translate.Level') }}</th>
                                <th>{{ __('translate.Status') }}</th>
                                <th>{{ __('translate.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($works as $maintenance)
                            <tr>
                                <td>{{$maintenance->user->name}}</td>
                                <td>{{$maintenance->created_at->toDateString()}}</td>
                                <td>{{$maintenance->created_at->toTimeString()}}</td>
                                <td>{{$maintenance->devices->name}}</td>
                                <td>{{$maintenance->devices->code}}</td>
                                <td>{{$maintenance->priority}}</td>
                                <td>
                                    @switch($maintenance->status)

                                        @case(0) pending @break
                                        @case(1) In progress @break
                                        @case(2) processed @break
                                        @case(3) canceled @break
                                        @default N/A @break
                                    @endswitch
                                </td>
                                <td><a href="{{url('maintenance/view/'.$maintenance->id)}}" class="ul-link-action text-info"
                                            data-toggle="tooltip" data-placement="top" title="Queried">
                                            <i class="i-Eye"></i>
                                        </a></td>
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