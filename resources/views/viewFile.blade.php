@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><b>DOCUMENT DETAILS</b></div>

                <div class="card-body">
                    <div class="panel panel-default">
                        <div class="panel-body" style="margin-top: 0px; padding-top: 0px">
                        <div class="form-group row">
            <div class="col-md-3"><b>{{ __('Patient ID') }}:</b></div>

            <div class="col-md-7">{{$document->patient()->pid}}</div>
           
          </div>
          <div class="form-group row">
            <div class="col-md-3"><b>{{ __('Patient Name') }}:</b></div>

            <div class="col-md-7">{{$document->patient()->name}}</div>
           
          </div>
          <div class="form-group row">
            <div class="col-md-3"><b>Diagnosis:</b></div>

            <div class="col-md-7">{{$document->title}}</div>
           
          </div>
          <div class="form-group row">
            <div class="col-md-3"><b>Document Creator:</b></div>

            <div class="col-md-7">{{$document->getDocumentCreator($document->user_id, $document->signer)}}</div>
           
          </div>
          <div class="form-group row">
            <div class="col-md-12"><b>Details of Diagnosis Result:</b></div>

            <div class="col-md-12">{{$document->diagnosis_details}}</div>
           
          </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
