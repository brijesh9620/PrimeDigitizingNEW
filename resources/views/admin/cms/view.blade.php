@extends(ADMIN_LAYOUT)
@section('content')
<div class="layout-px-spacing">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-spacing">
        <div class="col-xl-4 col-lg-6 col-md-5 col-sm-12 layout-top-spacing">
            <div class="education layout-spacing ">
                <div class="widget-content widget-content-area">
                    <div class="row">
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8">
                            <h3 class="">Page Content</h3>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                            <a class="edit btn btn-outline-primary float-right" href="{{ADMIN_URL}}cms-pages/edit/{{$id}}">
                                Edit
                            </a>
                        </div>
                    </div>
                    <div class="timeline-alter">
                        <div class="item-timeline">
                            <div class="t-meta-date">
                                <p class="">Page Title</p>
                            </div>
                            <div class="t-text">
                                <p><?= $modelCms->v_title; ?></p>
                            </div>
                        </div>
                        <div class="item-timeline">
                            <div class="t-meta-date">
                                <p class="">Meta Title</p>
                            </div>
                            <div class="t-text">
                                <p><?= $modelCms->v_meta_title; ?></p>
                            </div>
                        </div>
                        <div class="item-timeline">
                            <div class="t-meta-date">
                                <p class="">Meta Keywords</p>
                            </div>
                            <div class="t-text">
                                <p><?= $modelCms->v_meta_keywords; ?></p>
                            </div>
                        </div>
                        <div class="item-timeline">
                            <div class="t-meta-date">
                                <p class="">Meta Description</p>
                            </div>
                            <div class="t-text">
                                <p><?= $modelCms->v_meta_description; ?></p>
                            </div>
                        </div>
                        <div class="item-timeline">
                            <div class="t-meta-date">
                                <p class="">Status:</p>
                            </div>
                            <div class="t-text">
                                <p><?= $modelCms->e_status == '1' ? ACTIVE_STATUS : INACTIVE_STATUS ?></p>
                            </div>
                        </div>
                        <div class="item-timeline">
                            <div class="t-meta-date">
                                <p class="">List Order</p>
                            </div>
                            <div class="t-text">
                                <p><?= $modelCms->i_order; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-6 col-md-7 col-sm-12 layout-top-spacing">
            <div class="skills layout-spacing ">
                <div class="widget-content widget-content-area">
                    <h3 class="">Page Preview</h3>
                    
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
<!-- <div class="page-content-wrapper">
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
</div> -->
<script>
function resizeIframe(obj) {
    obj.style.height = obj.contentWindow.document.body.scrollHeight + 'px';
}
</script>
@stop