@extends('layouts.master')
@section('main-content')
@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection

@section('main-content')

<div class="breadcrumb">
    <h1>Application Details for {{$applications->users->firstname}}</h1>
    <ul>
        <li><a href="/employees">{{$applications->department->name}}</a></li>
        <li>{{ __('translate.Employee_Details') }}</li>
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
                                <form @submit.prevent="Update_Employee_Basic()">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label for="FirstName"
                                                class="ul-form__label">{{ __('translate.FirstName') }} <span
                                                    class="field_required"></span></label>
                                                    <input value="{{$applications->users->firstname}}" class="form-control">

                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="LastName" class="ul-form__label">{{ __('translate.LastName') }}
                                                <span class="field_required"></span></label>
                                                <input value="{{$applications->users->lastname}}" class="form-control" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Gender') }} <span
                                                    class="field_required"></span></label>
                                            <select class="form-control">
                                                <option value="{{$applications->users->gender}}">{{$applications->users->gender}}</option>
                                                </select>                                            
                                        </div>

                                        
                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label"
                                                for="picker3">{{ __('translate.Birth_date') }}</label>

                                                <input type="date" format="yyy-MM-dd" value="{{$applications->users->dob}}" class="form-control" readonly>

                                        </div>



                                        <div class="form-group col-md-4">
                                            <label for="inputEmail4"
                                                class="ul-form__label">{{ __('translate.Email_Address') }} <span
                                                    class="field_required"></span></label>
                                            <input value="{{$applications->users->email}}" class="form-control">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="country" class="ul-form__label">{{ __('translate.Country') }}
                                                <span class="field_required"></span></label>
                                                <input value="{{$applications->users->country}}" class="form-control" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="city" class="ul-form__label">{{ __('translate.City') }} </label>
                                            <input value="{{$applications->users->city}}" class="form-control" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="province" class="ul-form__label">{{ __('translate.Province') }}
                                            </label>
                                            <input value="{{$applications->users->state}}" class="form-control" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="address"
                                                class="ul-form__label">{{ __('translate.Address') }}</label>
                                                <input value="{{$applications->users->address}}" class="form-control" readonly>
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label for="phone"
                                                class="ul-form__label">{{ __('translate.Phone_Number') }}<span
                                                    class="field_required"></span></label>
                                                    <input value="{{$applications->users->phone}}" class="form-control" readonly>
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label"
                                                for="picker3">{{ __('translate.Joining_Date') }}</label>

                                                <input type="date" value="{{$applications->year_joined}}" class="form-control" readonly>

                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label"
                                                for="picker3">{{ __('translate.Last_Promotion') }}</label>

                                                <input value="{{$applications->last_pro}}" type="date" class="form-control" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Designation') }} <span
                                                    class="field_required"></span></label>
                                            <input class="form-control" value="{{$applications->current_po}}" readonly>

                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Proposed_Designation') }} <span
                                                    class="field_required"></span></label>
                                            <input class="form-control" value="{{$applications->pro_po}}" readonly>

                                        </div>


                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Department') }} <span
                                                    class="field_required"></span></label>
                                            <select class="form-control">
                                                <option value="{{$applications->department->name}}">{{$applications->department->name}}</option>
                                            </select>

                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Faculty') }} <span
                                                    class="field_required"></span></label>
                                            
                                                <select class="form-control" readonly>
                                                <option value="{{$applications->faculty->name}}">{{$applications->faculty->name}}</option>
                                            </select>
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label class="ul-form__label">{{ __('translate.Qualifications') }} <span
                                                    class="field_required"></span></label>
                                            <textarea type="text" class="form-control" name="description" readonly>{{$applications->qualifications}}</textarea>
                                        
                                        </div>


                                    </div>

                                    
                                </form>
                                <!-- end::form -->
                            </div>
                        </div>



                        {{-- Document --}}
                        <div class="tab-pane fade" id="nav-document" role="tabpanel" aria-labelledby="nav-document-tab">

                            <div class="row" id="section_document_list">
                                <div class="col-md-12">
                                    <div class="text-left">
                                        <div class="text-left bg-transparent">
                                        </div>
                                        <div class="table-responsive">
                                            <table id="ul-contact-list" class="display table data_datatable">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('translate.Title') }}</th>
                                                        <th>{{ __('translate.Attachment') }}</th>
                                                        <th>{{ __('translate.Action') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($documents as $document)
                                                    <tr>
                                                        <td>{{$document->name}}</td>
                                                        <td>
                                                            <a href="{{ asset('assets/employee/documents/'.$document->attachment) }}"
                                                                target="_blank">
                                                                {{$document->attachment}}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a @click="Edit_Document( {{ $document}})"
                                                                class="ul-link-action text-success"
                                                                data-toggle="tooltip" data-placement="top" title="Edit">
                                                                <i class="i-Edit"></i>
                                                            </a>
                                                            <a @click="Remove_Document( {{ $document->id}})"
                                                                class="ul-link-action text-danger mr-1"
                                                                data-toggle="tooltip" data-placement="top"
                                                                title="Delete">
                                                                <i class="i-Close-Window"></i>
                                                            </a>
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

                        {{-- Social media --}}
                        

                        {{-- Work Experience --}}
                        <div class="tab-pane fade" id="nav-experience" role="tabpanel"
                            aria-labelledby="nav-experience-tab">

                            <div class="row" id="section_Experience_list">
                                <div class="col-md-12">
                                    <div class="text-left">
                                        <div class="text-left bg-transparent">                                            
                                        </div>
                                        <div class="table-responsive">
                                            <table id="ul-contact-list" class="display table data_datatable">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('translate.Title') }}</th>
                                                        <th>{{ __('translate.Company') }}</th>
                                                        <th>{{ __('translate.Start_Date') }}</th>
                                                        <th>{{ __('translate.Finish_Date') }}</th>
                                                        <th>{{ __('translate.Action') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($experiences as $experience)
                                                    <tr>
                                                        <td>{{$experience->name}}</td>
                                                        <td>{{$experience->company_name}}</td>
                                                        <td>{{$experience->start_date}}</td>
                                                        <td>{{$experience->finish_date}}</td>
                                                        <td>
                                                            <a @click="Edit_Experience( {{ $experience}})"
                                                                class="ul-link-action text-success"
                                                                data-toggle="tooltip" data-placement="top" title="Edit">
                                                                <i class="i-Edit"></i>
                                                            </a>
                                                            <a @click="Remove_Experience( {{ $experience->id}})"
                                                                class="ul-link-action text-danger mr-1"
                                                                data-toggle="tooltip" data-placement="top"
                                                                title="Delete">
                                                                <i class="i-Close-Window"></i>
                                                            </a>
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

                        
                        <div class="tab-pane fade" id="nav-training" role="tabpanel" aria-labelledby="nav-training-tab">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="text-left">
                                        <div class="table-responsive">
                                            <table id="ul-contact-list" class="display table data_datatable">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('translate.Company') }}</th>
                                                        <th>{{ __('translate.Trainer') }}</th>
                                                        <th>{{ __('translate.Training_Skill') }}</th>
                                                        <th>{{ __('translate.Start_Date') }}</th>
                                                        <th>{{ __('translate.Finish_Date') }}</th>
                                                        <th>{{ __('translate.Training_Cost') }}</th>
                                                        <th>{{ __('translate.Status') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($trainings as $training)
                                                    <tr>
                                                        <td>{{$training->company->name}}</td>
                                                        <td>{{$training->trainer->name}}</td>
                                                        <td>{{$training->TrainingSkill->training_skill}}</td>
                                                        <td>{{$training->start_date}}</td>
                                                        <td>{{$training->end_date}}</td>
                                                        <td>{{$training->training_cost}}</td>
                                                        <td>
                                                            @if($training->status)
                                                            <span
                                                                class="badge badge-success m-2">{{ __('translate.Active') }}</span>
                                                            @else
                                                            <span
                                                                class="badge badge-danger m-2">{{ __('translate.Inactive') }}</span>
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
                        
                        <div class="tab-pane fade" id="nav-comments" role="tabpanel" aria-labelledby="nav-comments-tab">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="text-left">
                                        <div class="table-responsive">
                                            <table id="ul-contact-list" class="display table data_datatable">
                                                <code>Comments</code>
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('translate.Company') }}</th>
                                                        <th>{{ __('translate.Trainer') }}</th>
                                                        <th>{{ __('translate.Training_Skill') }}</th>
                                                        <th>{{ __('translate.Start_Date') }}</th>
                                                        <th>{{ __('translate.Finish_Date') }}</th>
                                                        <th>{{ __('translate.Training_Cost') }}</th>
                                                        <th>{{ __('translate.Status') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($trainings as $training)
                                                    <tr>
                                                        <td>{{$training->company->name}}</td>
                                                        <td>{{$training->trainer->name}}</td>
                                                        <td>{{$training->TrainingSkill->training_skill}}</td>
                                                        <td>{{$training->start_date}}</td>
                                                        <td>{{$training->end_date}}</td>
                                                        <td>{{$training->training_cost}}</td>
                                                        <td>
                                                            @if($training->status)
                                                            <span
                                                                class="badge badge-success m-2">{{ __('translate.Active') }}</span>
                                                            @else
                                                            <span
                                                                class="badge badge-danger m-2">{{ __('translate.Inactive') }}</span>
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
                </div>
            </div>            
        </div>
</section>


@endsection

@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script src="{{asset('assets/js/vendor/vuejs-datepicker/vuejs-datepicker.min.js')}}"></script>



<script type="text/javascript">
    $(function () {
      "use strict";

        $('.data_datatable').DataTable( {
            "processing": true, // for show progress bar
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

@endsection