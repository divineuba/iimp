@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('public/assets/styles/vendor/datatables.min.css')}}">
@endsection

@section('main-content')

<div class="breadcrumb">
    <h1>{{ __('Work Request') }}</h1>
    <ul>
        <li><a href="{{route('staff_apply')}}">{{ __('Work Request Details') }}</a></li>
        <li>NB: Work Request Details</li>
    </ul>
</div>
<div class="separator-breadcrumb border-top"></div>

<!-- content goes here -->

<div class="row mb-5" id="section_Project_Create">
    <div class="col-lg-12 mb-3">
        <div class="card">

            <!--begin::form-->
            <form @submit.prevent="Create_Project()">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="title" class="ul-form__label">{{ __('translate.Devices') }} <span
                                    class="field_required">*</span></label>

                                    <input class="form-control" type="text" value="{{$works->devices->name}}"  readonly/>
                                    
                        </div>

                        <div class="col-md-4">
                            <label for="start_date" class="ul-form__label">{{ __('translate.Maintenance_no') }} <span
                                    class="field_required">*</span></label>

                                    <input type="text" class="form-control" id="maintenanceno"
                                                value="{{$works->lot}}"  readonly>                                          
                        </div>

                        <div class="col-md-4">
                            <label for="end_date" class="ul-form__label">{{ __('translate.Level') }} <span
                                    class="field_required">*</span></label>

                                    <select class="selectpicker form-control" required>
                                            <option value="High">High</option>
                                            <option value="Medium">Medium</option>
                                            <option value="Low">Low</option>
                                    </select>
                        </div>

                        
                        <div class="col-md-12">
                            <label for="description" class="ul-form__label">{{ __('translate.Description') }}</label>
                            <textarea type="text" class="form-control" name="description" id="description">{{$works->description}}</textarea>
                        </div>

                    </div>



                    <div class="row mt-5">
                        <div class="col-lg-3">
                            <button type="submit" class="btn btn-primary">
                                {{ __('translate.Edit') }}
                            </button>

                            <button type="submit" class="btn btn-danger">
                                {{ __('translate.Submit') }}
                            </button>
                        </div>                        
                    </div>
                </div>
            </form>

            <!-- end::form -->
        </div>
    </div>

</div>



<h4>Work Orders for {{$works->devices->name}} <strong>Work Request ID: {{$works->lot}}</strong></h4>
<div class="separator-breadcrumb border-top"></div>


<div class="row" id="section_Project_Create">
    <div class="col-lg-12 mb-3">
        <div class="card">
            
            
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table id="ul-contact-list" class="display table data_datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('translate.Technician_Name') }}</th>
                                    <th>{{ __('translate.Approval_Officer') }}</th>
                                    <th>{{ __('translate.Type') }}</th>
                                    <th>{{ __('translate.Date') }}</th>
                                    <th>{{ __('translate.Hour') }}</th>
                                    <th>{{ __('translate.Status') }}</th>
                                    <th>{{ __('translate.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                @foreach($orders as $maintenance)
                                
                                
                                <tr>
                                    <td><strong>{{$maintenance->maintenanceTechnician->user->name}}</strong></td>
                                    <td>By System</td>
                                    <td>{{$maintenance->type}}</td>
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
    </div>

</div>


@endsection

@section('page-js')
<script src="{{asset('public/assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('public/assets/js/datatables.script.js')}}"></script>
<script src="{{asset('public/assets/js/vendor/vuejs-datepicker/vuejs-datepicker.min.js')}}"></script>
<script src="{{asset('public/assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('public/assets/js/echart.options.min.js')}}"></script>



<script type="text/javascript">
    $(function () {
      "use strict";

        $('.data_datatable').DataTable( {
            "processing": true,
           
            dom: "<'row'<'col-sm-12 col-md-7'lB><'col-sm-12 col-md-5 p-0'f>>rtip",
            oLanguage:
                { 
                sLengthMenu: "_MENU_", 
                sSearch: '',
                sSearchPlaceholder: "Search..."
            },
            buttons: [
                {
                    extend: 'collection',
                    text: 'EXPORT',
                    buttons: [
                        'csv','excel', 'pdf', 'print'
                    ]
            }]
        });

    });
</script>


<script>
    let echartElemleave = document.getElementById('echart_leave');
if (echartElemleave) {
    let echart_leave = echarts.init(echartElemleave);
    echart_leave.setOption({
        ...echartOptions.defaultOptions,
        ... {
            legend: {
                show: true,
                bottom: 0,
            },
            series: [{
                type: 'pie',
                ...echartOptions.pieRing,

                label: echartOptions.pieLabelCenterHover,
                data: [{
                    name: 'Taken',
                    value: @json(5),
                    itemStyle: {
                        color: '#f26523',
                    }
                }, {
                    name: 'remaining',
                    value: @json(5),
                    itemStyle: {
                        color: '#ced4da',
                    }
                }]
            }]
        }
    });
    $(window).on('resize', function() {
        setTimeout(() => {
            echart_leave.resize();
        }, 500);
    });
}





</script>




@endsection