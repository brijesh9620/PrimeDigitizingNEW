@extends('admin.layouts.default')
@section('content')
<style>
    .error-inner{color: red;}
    .duplicate-error{color:red;}
</style>
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-edit"></i>Edit Email Template
                </div>
            </div>
            <div class="portlet-body form">

                <form action="{{ ADMIN_URL }}email_template/edit/{{ $id }}" class="form-horizontal" id="frmEdit" method="POST" onsubmit="return false;">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Template Title:
                                            <span class="redLabel">
                                                *
                                            </span>
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon required" name="v_template_title" placeholder="Template Title" id="v_template_title" value="{{$records->v_template_title}}" maxlength="250" readonly />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Template Subject:
                                            <span class="redLabel">
                                                *
                                            </span>
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon required" name="v_template_subject" placeholder="Template Subject" value="{{$records->v_template_subject}}" id="v_template_subject" maxlength="250" />                                            
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Email Content<span class="redLabel">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <textarea id="CkEditor" name="t_email_content" class="form-control ckeditor input-icon required " placeholder="Email Content">{{ str_replace('[SITE_URL]', SITE_URL, trim($records->t_email_content)) }} </textarea>
                                            <br>
                                            <p>    
                                                <span style="color:red"><strong>Note:</strong> Please do not delete keywords written with [] e.g. [SITE_NAME] System will replace it with actual value while sending email to end user.</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next"> Save <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}email_template" class="btn btn-outline-danger button-previous">Cancel </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop