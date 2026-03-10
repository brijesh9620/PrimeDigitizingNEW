@extends('admin.layouts.default')
@section('content')
<style>
    .error-inner{color: red;}
    .duplicate-error{color: red;}
</style>
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
    		<div class="portlet-title">
    			<div class="caption">
    				<i class="fa fa-plus"></i>Add Email Templates
    			</div>
    		</div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" id="frmAdd" name="frmAdd" onsubmit="return false;" action="{{ADMIN_URL}}email_template/add" enctype="multipart/form-data">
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
											<input type="text" class="form-control input-icon required" name="v_template_title" placeholder="Template Title" id="v_template_title" maxlength="250" />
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
                                            <input type="text" class="form-control input-icon required" name="v_template_subject" placeholder="Template Subject" id="v_template_subject" maxlength="250" />                                            
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Email Content<span class="redLabel">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <textarea id="t_email_content" name="t_email_content" class="form-control ckeditor input-icon required" placeholder="Email Content"></textarea>                         
                                        </div>
                                    </div>                                    
                                </div>
						     </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                 <button type="submit" class="btn blue-madison button-next">Save  <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}email_template" class=" btn btn-outline-danger button-previous">Cancel </a>
                                   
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
$(document).ready(function(){
   //$("#t_email_content").ckeditor();  
       CKEDITOR.on( 't_email_content', function( ev )
       {
          // Take the dialog name and its definition from the event
          // data.
          var dialogName = ev.data.name;
          var dialogDefinition = ev.data.definition;

          // Check if the definition is from the dialog we're
          // interested on (the Link and Image dialog).
          if ( dialogName == 'link' || dialogName == 'image' )
          {
             // remove Upload tab
             dialogDefinition.removeContents( 'Upload' );
             dialogDefinition.removeContents( 'Advanced' );
          }
       });
    });
</script>
@stop