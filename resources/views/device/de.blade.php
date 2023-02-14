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

                            <a class="nav-item nav-link" id="nav-document-tab" data-toggle="tab" href="#nav-document"
                                role="tab" aria-controls="nav-document"
                                aria-selected="false">{{ __('translate.Document') }}</a>

                            <a class="nav-item nav-link" id="nav-experience-tab" data-toggle="tab"
                                href="#nav-experience" role="tab" aria-controls="nav-experience"
                                aria-selected="false">{{ __('translate.Experience') }}</a>                            
                            <a class="nav-item nav-link" id="nav-training-tab" data-toggle="tab" href="#nav-training"
                                role="tab" aria-controls="nav-training"
                                aria-selected="false">{{ __('translate.Training') }} </a>                            
                        </div>
                    </nav>
                    <div class="tab-content ul-tab__content p-3" id="nav-tabContent">
                        {{-- Basic Information --}}
                        <div class="tab-pane fade active show" id="nav-basic" role="tabpanel"
                            aria-labelledby="nav-basic-tab">

                            <div class="row">
                                <!--begin::form-->
                                <form action="{{route('staff_apply')}}" method="post" enctype="multipart/form-data">
                                    @csrf

                                    <input name="type" value="basic" hidden>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label for="Device_Name"
                                                class="ul-form__label">{{ __('translate.Device_Name') }} <span
                                                    class="field_required">*</span></label>
                                            <input type="text" class="form-control" id="Device_Name" name="devicename"
                                                placeholder="{{ __('translate.Enter_Device_Name') }}"
                                                value="">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="Device_RegNo" class="ul-form__label">{{ __('translate.Device_RegNo') }}
                                                <span class="field_required">*</span></label>
                                            <input type="text" class="form-control" id="Device_RegNo" name="deviceregno"
                                                placeholder="{{ __('translate.Enter_Device_RegNo') }}"
                                                value="">                                          
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Device_Serial') }} <span
                                                    class="field_required">*</span></label>
                                                    <input class="form-control" id="Device_Serial" name="serial_number" value="">                                                
                                        </div>
                        
                        
                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Device_Model') }} <span
                                                    class="field_required">*</span></label>
                                                    <input class="form-control" type="text" id="Device_Model" name="model" value="">                                                
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label for="country" class="ul-form__label">{{ __('translate.Office_Ext') }}
                                                <span class="field_required">*</span></label>
                                                <input class="form-control" type="text" id="Office_Ext" name="exten" value="">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="email" class="ul-form__label">{{ __('translate.Email') }} </label>
                                            <input class="form-control" type="email" id="email" name="email" value="">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="purchase" class="ul-form__label">{{ __('translate.Device_Purchase') }}
                                            </label>
                                            <input class="form-control" type="date" id="purchase" name="purchase" value="">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="issue"
                                                class="ul-form__label">{{ __('translate.Device_issue') }}</label>
                                                <input class="form-control" type="date" id="issue" name="issue" value="">                                            
                                        </div>
                                        

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label"
                                                for="picker3">{{ __('translate.Device_installation') }}</label>

                                                <input type="date" value="" name="installation" id="installation" class="form-control" required>

                                        </div>

                                        
                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Unit') }} <span
                                                    class="field_required"></span></label>
                                                    
                                                <select class="selectpicker form-control" required>
                                                    @foreach($units as $unit)
                                                        <option value="{{$unit->id}}">{{$unit->room}}</option>
                                                    @endforeach
                                                </select>


                                        </div>


                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-lg-6">
                                            <button type="submit" class="btn btn-primary">
                                                {{ __('translate.Submit') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <!-- end::form -->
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