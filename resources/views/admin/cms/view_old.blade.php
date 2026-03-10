@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
    		<div class="portlet-title">
    			<div class="caption">
    				<i class="fa fa-eye"></i> {{ $title }}
    			</div>
                <div class="actions">
                    <a href="{{ ADMIN_URL }}cms-pages" class=" btn blue-madison button-previous"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                </div>
    		</div>
            <div class="portlet-body form">
                <form class="form-horizontal">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Page Title: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $modelCms->v_title; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Meta Title: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $modelCms->v_meta_title; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Meta Keywords: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $modelCms->v_meta_keywords; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Meta Description: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $modelCms->v_meta_description; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                            <div class="row">                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Status: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $modelCms->e_status == '1' ? ACTIVE_STATUS : INACTIVE_STATUS ?></p>
                                        </div>
                                    </div>    
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>List Order: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $modelCms->i_order; ?></p>
                                        </div>
                                    </div>    
                                </div>  
                                                                 
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label col-md-2"><strong>Page Preview: </strong></label>
                                        <div class="col-md-10 mt10">
                                            @if($modelCms->e_status == '1')
                                                <iframe src="{{ SITE_URL. $modelCms->v_slug }}" style="width: 100%; border: none;" onload="resizeIframe(this)"></iframe>
                                            @else
                                                {!! str_replace('[SITE_URL]', SITE_URL, str_replace('[site_url]', SITE_URL, $modelCms->t_content)) !!}
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-9">
                                    <a href="{{ ADMIN_URL }}cms-pages" class=" btn blue-madison button-previous"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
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
function resizeIframe(obj) {
    obj.style.height = obj.contentWindow.document.body.scrollHeight + 'px';
}
</script>
@stop