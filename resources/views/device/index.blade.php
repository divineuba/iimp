@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('public/assets/styles/vendor/datatables.min.css')}}">
@endsection

<div class="breadcrumb">
    <h1>{{ __('translate.Device_List') }}</h1>
    <ul>
        <li><a href="/client_tasks">{{ __('translate.Devices') }}</a></li>
        <li>{{ __('translate.Device_List') }}</li>
    </ul>
</div>

<div class="separator-breadcrumb border-top"></div>

<div class="row" id="section_client_Task_list">
    <div class="col-md-12">
        <div class="card text-left">
            <div class="card-header text-right bg-transparent">
                <a class="btn btn-primary btn-md m-1" href="{{route('device_create')}}"><i class="i-Add text-white mr-2"></i>
                    {{ __('translate.Create') }}</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="ul-contact-list" class="display table">
                        <thead>
                            <tr>
                                <th>{{ __('translate.Device_RegNo') }}</th>
                                <th>{{ __('translate.Device_Owner') }}</th>
                                <th>{{ __('translate.Device_Name') }}</th>
                                <th>{{ __('translate.Device_Model') }}</th>
                                <th>{{ __('translate.Device_Serial') }}</th>
                                <th>{{ __('translate.Device_Location') }}</th>
                                <th>{{ __('translate.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($devices as $device)
                            <tr>
                                <td><a href="{{url('device/view/'.$device->id)}}">{{$device->code}}</a></td>
                                <td>{{$device->technicalfile->ownername}}</td>
                                <td>{{$device->name}}</td>
                                <td>{{$device->model}}</td>
                                <td>{{$device->serial_number}}</td>
                                <td>
                                 {{$device->unit->room}}
                                </td>
                                <td>
                                    
                                    

                                    @if($device->status == 1 && $device->query_id == '')
                                        <a href="{{url('staff_update/'.$device->id)}}" class="ul-link-action text-info"
                                            data-toggle="tooltip" data-placement="top" title="Show">
                                            <i class="i-Edit"></i>
                                        </a>
                                    @elseif($device->status == 1 && $device->query_id != '')
                                        <a href="{{url('staff_query/'.$device->id)}}" class="ul-link-action text-info"
                                            data-toggle="tooltip" data-placement="top" title="Update">
                                            <i class="i-Edjt"></i>
                                        </a>
                                    @else
                                        <a href="{{url('device/view/'.$device->id)}}" class="ul-link-action text-info"
                                            data-toggle="tooltip" data-placement="top" title="Queried">
                                            <i class="i-Eye"></i>
                                        </a>
                                    @endif
                                
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Add & Task Client -->
        <div class="modal fade" id="Client_Task_Modal" tabindex="-1" role="dialog" aria-labelledby="Client_Task_Modal"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('translate.Create') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <!--begin::form-->
                        <form @submit.prevent="Create_Task()">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="title" class="ul-form__label">{{ __('translate.Title') }} <span
                                            class="field_required">*</span></label>
                                    <input type="text" v-model="task.title" class="form-control" name="title" id="title"
                                        placeholder="{{ __('translate.Enter_Task_Title') }}">
                                    <span class="error" v-if="errors && errors.title">
                                        @{{ errors.title[0] }}
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <label for="start_date" class="ul-form__label">{{ __('translate.Start_Date') }}
                                        <span class="field_required">*</span></label>

                                    <vuejs-datepicker id="start_date" name="start_date"
                                        placeholder="{{ __('translate.Enter_Start_Date') }}" v-model="task.start_date"
                                        input-class="form-control" format="yyyy-MM-dd"
                                        @closed="task.start_date=formatDate(task.start_date)">
                                    </vuejs-datepicker>

                                    <span class="error" v-if="errors && errors.start_date">
                                        @{{ errors.start_date[0] }}
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <label for="end_date" class="ul-form__label">{{ __('translate.Finish_Date') }} <span
                                            class="field_required">*</span></label>

                                    <vuejs-datepicker id="end_date" name="end_date"
                                        placeholder="{{ __('translate.Enter_Finish_date') }}" v-model="task.end_date"
                                        input-class="form-control" format="yyyy-MM-dd"
                                        @closed="task.end_date=formatDate(task.end_date)">
                                    </vuejs-datepicker>

                                    <span class="error" v-if="errors && errors.end_date">
                                        @{{ errors.end_date[0] }}
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <label class="ul-form__label">{{ __('translate.Company') }} <span
                                            class="field_required">*</span></label>
                                    <v-select @input="Selected_Company"
                                        placeholder="{{ __('translate.Choose_Company') }}" v-model="task.company_id"
                                        :reduce="label => label.value"
                                        :options="companies.map(companies => ({label: companies.name, value: companies.id}))">
                                    </v-select>

                                    <span class="error" v-if="errors && errors.company_id">
                                        @{{ errors.company_id[0] }}
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <label class="ul-form__label">{{ __('translate.Project') }} <span
                                            class="field_required">*</span></label>
                                    <v-select @input="Selected_Project"
                                        placeholder="{{ __('translate.Select_Project') }}" v-model="task.project_id"
                                        :reduce="label => label.value"
                                        :options="projects.map(projects => ({label: projects.title, value: projects.id}))">
                                    </v-select>
                                    <span class="error" v-if="errors && errors.project_id">
                                        @{{ errors.project_id[0] }}
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <label for="summary" class="ul-form__label">{{ __('translate.Summary') }} <span
                                            class="field_required">*</span></label>
                                    <input type="text" v-model="task.summary" class="form-control" name="summary"
                                        id="summary" placeholder="{{ __('translate.Enter_task_Summary') }}">
                                    <span class="error" v-if="errors && errors.summary">
                                        @{{ errors.summary[0] }}
                                    </span>
                                </div>


                                <div class="col-md-4">
                                    <label class="ul-form__label">{{ __('translate.Priority') }} <span
                                            class="field_required">*</span></label>
                                    <v-select @input="Selected_Priority"
                                        placeholder="{{ __('translate.Select_Priority') }}" v-model="task.priority"
                                        :reduce="(option) => option.value" :options="
                                            [
                                                {label: 'Urgent', value: 'urgent'},
                                                {label: 'High', value: 'high'},
                                                {label: 'Medium', value: 'medium'},
                                                {label: 'Low', value: 'low'},
                                            ]">
                                    </v-select>

                                    <span class="error" v-if="errors && errors.priority">
                                        @{{ errors.priority[0] }}
                                    </span>
                                </div>

                                <div class="col-md-12">
                                    <label for="description"
                                        class="ul-form__label">{{ __('translate.Description') }}</label>
                                    <textarea type="text" v-model="task.description" class="form-control"
                                        name="description" id="description"
                                        placeholder="{{ __('translate.Enter_description') }}"></textarea>
                                </div>
                            </div>


                            <div class="row mt-3">
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary" :disabled="SubmitProcessing">
                                        {{ __('translate.Submit') }}
                                    </button>
                                    <div v-once class="typo__p" v-if="SubmitProcessing">
                                        <div class="spinner spinner-primary mt-3"></div>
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