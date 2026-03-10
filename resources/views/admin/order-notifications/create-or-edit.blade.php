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
                @if(!isset($record))
                    <?php
                    $queryString = '';
                    $type = isset($_GET['type']) ? $_GET['type'] : '';
                    if ($type != '') {
                        $queryString = '?type=' . $type;
                    }
                    ?>
                <form action="{{action('Admin\OrderNotificationsController@store')}}" class="form-horizontal" id="frmAdd_new" method="POST" >
                    <input type="hidden" value="{{ action('Admin\OrderNotificationsController@getIndex') }}" name="redirect_url" id="redirect_url">
                @else
                <form action="{{action('Admin\OrderNotificationsController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST">
                    <input type="hidden" value="{{ action('Admin\OrderNotificationsController@getIndex') }}" name="redirect_url" id="redirect_url">
                @endif
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    @if(isset($record))
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            ID
                                        </label>
                                        <div class="col-md-4 pt5">
                                            <label class="pt5">{{ $record->id }}</label>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                           Text <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4 pt5">
                                            <textarea name="text" class="form-control input-icon required " placeholder="Text" id="text">{{ old('text', empty($record) ? '' : $record->text) }}</textarea>
                                            @if ($errors->has('text'))
                                            <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                                            @endif  
                                        </div>
                                       
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Type <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon required" id="type" name="type" placeholder="type">
                                                <option value="">Select</option>
                                                <option value="Order" @if(old('type', empty($record))) " "; @else @if($record->type == 'Order') selected="selected"; @endif @endif>{{'Order'}}</option>
                                                <option value="Quote" @if(old('type', empty($record))) " "; @else @if($record->type == 'Quote') selected="selected"; @endif @endif>{{'Quote'}}</option>
                                            </select>
                                            @if ($errors->has('type'))
                                            <span class="help-block help-block-error" >{{ $errors->first('type') }}</span>
                                            @endif  
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon required" id="is_active" name="is_active" placeholder="Status">
                                                <option value="">Select</option>
                                                <option value="1" @if(old('is_active', empty($record))) " "; @else @if($record->is_active == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                                <option value="0" @if(old('is_active', empty($record))) " "; @else @if($record->is_active == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                            </select>
                                            @if ($errors->has('is_active'))
                                            <span class="help-block help-block-error" >{{ $errors->first('is_active') }}</span>
                                            @endif  
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next">Submit <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}order-notifications" class="btn btn-outline-danger button-previous">Cancel </a>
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