@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('public/assets/styles/vendor/datatables.min.css')}}">
@endsection

@section('main-content')

<div class="breadcrumb">
    <h1>{{ __('Work Request') }}</h1>
    <ul>
        <li><a href="{{route('staff_apply')}}">{{ __('Work Request') }}</a></li>
        <li>NB: Add New Maintenance for Device</li>
    </ul>
</div>
<div class="separator-breadcrumb border-top"></div>

<!-- content goes here -->

<div class="row" id="section_Project_Create">
    <div class="col-lg-12 mb-3">
        <div class="card">

            <!--begin::form-->
            <form @submit.prevent="Create_Project()">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="title" class="ul-form__label">{{ __('translate.Devices') }} <span
                                    class="field_required">*</span></label>
                                    <select class="selectpicker form-control" name="device" required>
                                        @foreach($devices as $device)
                                            <option value="{{$device->id}}">{{$device->name}}</option>
                                        @endforeach
                                    </select>
                        </div>

                        <div class="col-md-4">
                            <label for="start_date" class="ul-form__label">{{ __('translate.Maintenance_no') }} <span
                                    class="field_required">*</span></label>

                                    <input type="text" class="form-control" id="maintenanceno" name="maintenanceno"
                                                placeholder="{{ __('translate.Maintenance_no') }}"
                                                value="{{$mainid}}" readonly>                                          
                        </div>

                        <div class="col-md-4">
                            <label for="end_date" class="ul-form__label">{{ __('translate.Level') }} <span
                                    class="field_required">*</span></label>

                                    <select class="selectpicker form-control" name="level" required>
                                            <option value="High">High</option>
                                            <option value="Medium">Medium</option>
                                            <option value="Low">Low</option>
                                    </select>
                        </div>

                        
                        <div class="col-md-12">
                            <label for="description" class="ul-form__label">{{ __('translate.Description') }}</label>
                            <textarea type="text" class="form-control" name="description"
                                id="description" placeholder="{{ __('translate.Enter_description') }}"></textarea>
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