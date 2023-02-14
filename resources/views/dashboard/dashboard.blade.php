@extends('layouts.staff')
@section('main-content')

<div class="breadcrumb">
    <h1>{{ __('translate.Dashboard') }}</h1>

</div>

<div class="separator-breadcrumb border-top"></div>

<div id="section_Dashboard_employee">

    <div class="row">
        <div class="col-lg-6 col-md-12 col-sm-12">
            <!-- ICON BG -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-header  border-0">
                            

                            
                        </div>

                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                        <div class="card-body text-center">
                            <i class="i-Dropbox"></i>
                            <div class="content">
                                <p class="text-muted mt-2 mb-0">{{ __('translate.Projects') }}</p>
                                <p class="text-primary text-24 line-height-1 mb-2">2</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                        <div class="card-body text-center">
                            <i class="i-Check"></i>
                            <div class="content">
                                <p class="text-muted mt-2 mb-0">{{ __('translate.Department_List') }}</p>
                                <p class="text-primary text-24 line-height-1 mb-2">{{count($getalldept)}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                        <div class="card-body text-center">
                            <i class="i-Gift-Box"></i>
                            <div class="content">
                                <p class="text-muted mt-2 mb-0">Devices</p>
                                <p class="text-primary text-24 line-height-1 mb-2">{{$device}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                        <div class="card-body text-center">
                            <i class="i-Letter-Open"></i>
                            <div class="content">
                                <p class="text-muted mt-2 mb-0">Work Requests</p>
                                <p class="text-primary text-24 line-height-1 mb-2"></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                        <div class="card-body text-center">
                            <i class="i-Letter-Open"></i>
                            <div class="content">
                                <p class="text-muted mt-2 mb-0">Pending WorkOrders</p>
                                <p class="text-primary text-24 line-height-1 mb-2">{{count($hods)}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-sm-12">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="card-title">WR Submitted vs Completed</div>
                    <div id="echart_leave"></div>
                </div>
            </div>
        </div>


    </div>

    <div class="row">
        <div class="col-lg-8 col-md-12">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="card-title">Work Orders</div>
                    <div id="echartLine"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-12">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="card-title">{{ __('translate.Projects_by_Status') }}</div>
                    <div id="echartTask"></div>
                </div>
            </div>
        </div>

    </div>    


    <div class="row">

        <div class="col-lg-12 col-sm-12">
            <div class="card o-hidden mb-4">
                <div class="card-header d-flex align-items-center border-0">
                    <h3 class="float-left card-title m-0">{{ __('translate.Latest_Applicants') }}</h3>
                </div>

                <div class="">
                    <div class="table-responsive">
                        <table id="user_table" class="table text-center">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('translate.Designation') }}</th>
                                    <th scope="col">{{ __('translate.Applicant') }}</th>
                                    <th scope="col">{{ __('translate.Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deansubmittion as $gets)
                                <tr>
                                    <td>{{$gets->current_po}}</td>
                                    <td>{{$user->firstname}}</td>
                                    <td>
                                        @if($gets->status == 5)
                                        <span class="badge badge-success m-2">{{ __('translate.Congratulations_Status') }}</span>
                                        @elseif($gets->status == 4)
                                        <span class="badge badge-warning m-2">{{ __('translate.Not_Started') }}</span>
                                        @elseif($gets->status == 3)
                                        <span class="badge badge-primary m-2">{{ __('translate.APC_Status') }}</span>
                                        @elseif($gets->status == 2)
                                        <span class="badge badge-danger m-2">{{ __('translate.Dean_Status') }}</span>
                                        @elseif($gets->status == 1)
                                        <span class="badge badge-secondary m-2">{{ __('translate.Hod_Status') }}</span>
                                        @endif
                                    </td>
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
@endsection

@section('page-js')
<script src="{{asset('public/assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('public/assets/js/echart.options.min.js')}}"></script>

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
                            name: 'Work Request Submitted',
                            value: @json(count($applicants)),
                            itemStyle: {
                                color: '#f26523',
                            }
                        }, {
                            name: 'Completed',
                            value: @json(count($applicants)),
                            itemStyle: {
                                color: '#ced4da',
                            }, 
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


    let echartElemTask = document.getElementById('echartTask');
    if (echartElemTask) {
        let echartTask = echarts.init(echartElemTask);
        echartTask.setOption({
            // color: ["#6D28D9", "#8B5CF6", "#A78BFA", "#C4B5FD", "#7C3AED"],
            color: ["#003f5c", "#58508d", "#bc5090", "#ff6361", "#ffa600"],

            tooltip: {
                show: true,
                backgroundColor: 'rgba(0, 0, 0, .8)'
            },

            series: [{
                    type: 'pie',
                    radius: '60%',
                    center: ['50%', '50%'],
                    data: [
                        @foreach ($task_status as $key => $value)
                            {
                            value:@json($value) , name:@json($key),
                            },
                        @endforeach

                    ],

                    itemStyle: {
                        emphasis: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    }
                }

            ]
        });
        $(window).on('resize', function() {
            setTimeout(() => {
                echartTask.resize();
            }, 500);
        });
    }

    let eLineWorkRequest = document.getElementById('echartLine');

    if(eLineWorkRequest) {
        let myChart = echarts.init(eLineWorkRequest);

        let option;


        

        option = {
            xAxis: {
                type: 'category',
                data: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
            },
            yAxis: {
                type: 'value'
            },
            series: [
                {
                data: [10, 30, 24, 18, 35, 17, 0],
                type: 'line'
                }
            ]
        };

        myChart.setOption(option);

        $(window).on('resize', function() {
            setTimeout(() => {
                myChart.resize();
            }, 500);
        });


    }
    


        
        
</script>

@endsection