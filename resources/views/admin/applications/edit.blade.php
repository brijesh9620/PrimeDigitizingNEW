@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-edit"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form  action="{{action('Admin\OrderApplicationsController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST">
                    <input type="hidden" value="{{ action('Admin\OrderApplicationsController@getIndex') }}" name="redirect_url" id="redirect_url">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Application Name
                                        </label>
                                        <div class="col-md-4 pt5">
                                            <label class="pt5">{{ $record->id }}</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Application Name <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4 pt5">
                                            <input type="text" class="form-control input-icon required alpha" name="applicationname" placeholder="Application Name" id="applicationname" value="{{ $record->name }}"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Type
                                            <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                        <select class="form-control form-filter input-sm required" id="type" name="type"  placeholder="Type">
                                            <option value="Embroidery" @if($record->type == 'Embroidery') selected="selected" @endif>Embroidery</option>
                                            <option value="VectorArt" @if($record->type == 'VectorArt') selected="selected" @endif>VectorArt</option>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="is_active" name="is_active">
                                                <option value="1" @if($record->is_active == '1') selected="selected" @endif>{{ACTIVE_STATUS}}</option>
                                                <option value="0" @if($record->is_active == '0') selected="selected" @endif>{{INACTIVE_STATUS}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next">Update <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}orderapplications" class="btn btn-outline-danger button-previous">Cancel </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

</script>

@stop