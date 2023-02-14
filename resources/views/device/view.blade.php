@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('public/assets/styles/vendor/datatables.min.css')}}">
@endsection

@section('main-content')

<div class="breadcrumb">
    <h1>{{ __('Add New Device') }}</h1>
    <ul>
        <li><a href="{{route('staff_apply')}}">{{ __('IIMP New Device') }}</a></li>
        <li>NB: Please input the right information</li>
    </ul>
</div>
<div class="separator-breadcrumb border-top"></div>

<!-- content goes here -->

<section class="ul-product-detail__tab" id="section_details_employee">
    <div class="row">

        

        <div class="col-lg-12 col-md-12 mt-4">
            <div class="card mt-2 mb-4 ">
                <div class="card-body">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <a class="nav-item nav-link active show" id="nav-basic-tab" data-toggle="tab"
                                href="#nav-basic" role="tab" aria-controls="nav-home"
                                aria-selected="true">{{ __('translate.Basic_Information') }}</a>

                            <a class="nav-item nav-link" id="nav-history-tab" data-toggle="tab" href="#nav-history"
                                role="tab" aria-controls="nav-history"
                                aria-selected="false">{{ __('translate.Maintenance_History') }}</a>
                            
                        </div>
                    </nav>
                    <div class="tab-content ul-tab__content p-3" id="nav-tabContent">
                        {{-- Basic Information --}}
                        <div class="tab-pane fade active show" id="nav-basic" role="tabpanel"
                            aria-labelledby="nav-basic-tab">

                            <div class="row">
                                <!--begin::form-->
                                <form>
                                    @csrf

                                    <input name="type" value="basic" hidden>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label for="Device_Name"
                                                class="ul-form__label">{{ __('translate.Device_Name') }} <span
                                                    class="field_required">*</span></label>
                                            <p>{{$device->name}}</p>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="Device_RegNo" class="ul-form__label">{{ __('translate.Device_RegNo') }}
                                                <span class="field_required">*</span></label>
                                                <p>{{$device->name}}</p>                               
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Device_Serial') }} <span
                                                    class="field_required">*</span></label>
                                                    <p>{{$device->serial_number}}</p>
                                        </div>
                        
                        
                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Device_Model') }} <span
                                                    class="field_required">*</span></label>
                                                    <p>{{$device->model}}</p>
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label for="country" class="ul-form__label">{{ __('translate.Office_Ext') }}
                                                <span class="field_required">*</span></label>
                                                <p>{{$device->technicalfile->phone_number}}</p>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="email" class="ul-form__label">{{ __('translate.Email') }} </label>
                                            <p>{{$device->technicalfile->email}}</p>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="purchase" class="ul-form__label">{{ __('translate.Device_Purchase') }}
                                            </label>
                                            <p>{{$device->technicalfile->date_of_purchase}}</p>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="issue"
                                                class="ul-form__label">{{ __('translate.Device_issue') }}</label>
                                                <p>{{$device->technicalfile->commissioning_date}}</p>
                                        </div>
                                        

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label"
                                                for="picker3">{{ __('translate.Device_installation') }}</label>

                                                <p>{{$device->technicalfile->installation_date}}</p>

                                        </div>

                                        
                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Unit') }} <span
                                                    class="field_required"></span></label>
                                                    
                                                    <p>{{$device->unit->room}}</p>


                                        </div>


                                    </div>

                                    
                                </form>
                                <!-- end::form -->
                            </div>
                        </div>


                        <div class="tab-pane fade" id="nav-history" role="tabpanel" aria-labelledby="nav-history-tab">

                            <div class="row" id="section_history_list">
                                <div class="col-md-12">
                                    <div class="text-left">
                                        <div class="text-left bg-transparent">
                                        </div>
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
                                                    @foreach($device->workRequests as $maintenance)
                                                    <tr>
                                                        <td>{{$maintenance->user->firstname}} {{$maintenance->user->lastname}}</td>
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

                        

                    </div>
                </div>
            </div>
        </div>
</section>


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