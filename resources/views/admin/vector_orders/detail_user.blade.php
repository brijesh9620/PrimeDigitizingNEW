<?php

use \App\Http\Controllers\Controller;
use Carbon\Carbon;
use Hashids\Hashids;

$hashids = new Hashids();
?>
@extends(ADMIN_LAYOUT)
@section('content')

<!--<link href="{{ SITE_URL }}css/order-descussion.css" rel="stylesheet" />-->
<!--<script src="{{FRONT_ASSET_URL}}js/plugins/media/fancybox.min.js{{ JS_VERSION }}"></script>-->
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/tabs-accordian/custom-tabs.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/tables/table-basic.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/timeline/custom-timeline.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/apps/mailing-chat.css" rel="stylesheet" type="text/css" />
<script src="{{ ADMIN_ASSET_URL }}assets/js/apps/mailbox-chat.js"></script>
<style>
    .error-inner{color:red;}
    .hide{display: none !important;}
    .table-hover:not(.table-dark) tbody tr:hover {
        background-color: none !important; 
        -webkit-transform: none !important; 
        transform: none !important; 
    }
</style>
<div class="layout-px-spacing box-inner-space">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>Order Details</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Orders</a></li>
                <li class="breadcrumb-item active"  aria-current="page"><a href="javascript:void(0);">Order Details - {{ $record->v_order_id }}</a></li>
            </ol>
        </nav>
    </div>

    <div class="row layout-top-spacing" id="cancel-row">
        <div id="tabsVertical" class="col-xl-10 col-lg-10 col-md-10 col-sm-10 layout-spacing">
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <h4>{{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}} Order Details - {{ $record->v_order_id }} 
                </div>
                <div class="widget-content widget-content-area designerSide-area">
                    <div class="container">
                        <div id="navSection" data-spy="affix" class="nav sidenav">
                            <p href="javascript: void(0);" class="ml-4 design_right"><h5 class="">Order No. {{$record->v_order_id}}</h5></p><br>
                            <p href="javascript: void(0);" class="ml-4 design_right">
                                @if($record['is_delete']==1)
                                <span class="badge outline-badge-danger mb-1">Canceled</span>
                                @elseif($record->i_order_status_id == 2)
                                <span class="badge outline-badge-warning mb-1">{{ $record->order_status->v_status }}</span>
                                @else
                                @if($record->i_order_status_id == '7' && isset($designerStatus) && $designerStatus != 'Paid')
                                <span class="badge outline-badge-primary mb-1">Paid</span>
                                @endif
                                <span class="badge outline-badge-primary mb-1">
                                    @if(auth()->guard('admin')->user()->e_user_type == 'Designer' || auth()->guard('admin')->user()->e_user_type == 'Sampling User' || auth()->guard('admin')->user()->e_user_type == 'Quality Control')

                                    {{($designerStatus != '') ? $designerStatus : $record->order_status->v_status}}
                                    @else
                                    {{ $record->i_order_status_id == '6' || $record->i_order_status_id == '7' ? 'Ready' : $record->order_status->v_status }}
                                    @endif
                                </span>
                                @endif

                                {{-- @if ($record->is_paid_order_reopend == 1)
                                    <span class="badge outline-badge-warning"> Edit Requested </span>
                                @elseif ($record->is_paid_order_reopend == 2 || $record->is_paid_order_reopend == 3)
                                    <span class="badge outline-badge-warning"> Edit In-Process </span>
                                @endif --}}
                            </p>
                            <div class="sidenav-content">
                                <a href="#order_detail" class="active nav-link view-link">Order details</a>
                                <a href="#order_timeline" class="nav-link view-link">Upload Timeline</a>
                                <a href="#upload_files" class="nav-link view-link">Upload files</a>
                                <a href="#order_logs" class="nav-link view-link">Order logs</a>
                                @if(auth()->guard('admin')->user()->e_user_type == 'Designer')
                                <a href="#order_chat" class="nav-link view-link" id="order_chat_sidebar" style={{$designerComment <= 0 ? "display:none" : ""}}>Chat <span class="badge badge-danger" id="designerUnreadCounterShow">{{$designerUnreadCount}}</span></a>
                                                                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="bio layout-spacing ">
                            <div class="row mt-3 mb-5 detail-row">
                                <div class="col-12">
                                    <div class="statbox widget box box-shadow designerSideMain">
                                        <div class="row widget-content widget-content-area widget-boxs designerSide">
                                            <div class="col-12 col-lg-12">
                                                <h3 class="">Order Detail
                                                    <?php
                                                    $extra_attr = '';
                                                    $class = '';
                                                    if (!empty($in_progress) && $in_progress->v_order_id == $record->v_order_id) {
                                                        ?>
                                                        <a class="float-right btn btn-outline-primary stop_work" data-id="{{$hashids->encode($record->id)}}" data-new="{{$record->v_order_id}}">Stop Work</a>
                                                        <?php
                                                    } else {
                                                        if (isset($alreadyDownloaded) && $alreadyDownloaded > 0 && !empty($alreadyDownloadedOrder)) {
                                                            $class = 'alreadyDownloaded';
                                                            $extra_attr = ' data-old=' . $alreadyDownloadedOrder->v_order_id . ' data-stop=' . $hashids->encode($alreadyDownloadedOrder->stop_order_id);
                                                        }
                                                        ?>
                                                        <a class="float-right btn btn-outline-primary start_work {{$class}}" {{$extra_attr}} data-id="{{$hashids->encode($record->id)}}" data-new="{{$record->v_order_id}}">Start Work</a>
                                                    <?php } ?>
                                                </h3>
                                                <div id="order_detail">
                                                    @include('admin.elements.order_layouts.order_detail_table')
                                                </div>

                                                @if($record['is_delete']==0)
                                                @if(in_array(auth()->guard('admin')->user()->e_user_type, ['Admin','Quality Control']) && (($record->i_order_status_id == 6 || $record->i_order_status_id == 11 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 1 || $record->is_paid_order_reopend == 2)) || $record->i_order_status_id == 8)))

                                                <div class="row">
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                                        <h3>Designed Files</h3>
                                                    </div>
                                                </div>

                                                <div class="bio-skill-box pt-0 pb-0">
                                                    <div class="row">
                                                        <div class="col-12 col-xl-6 col-lg-12 mb-xl-5 mb-5 ">
                                                            <div class="d-flex b-skills">
                                                                <div class="">
                                                                    <h5> Sample Image: </h5>
                                                                    <?php
                                                                    $Sample_files = [];
                                                                    $Sample_file_Names = [];
                                                                    if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                                                                        $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                                                                        $Sample_files = json_decode($record->design_files->v_designer_sample_file);
                                                                        if (json_last_error() !== 0) {
                                                                            $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                                                                            $Sample_files[] = $record->design_files->v_designer_sample_file;
                                                                        }
                                                                    }
                                                                    ?>
                                                                    @if(isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file!= '' && !empty($Sample_files))
                                                                    <?php
                                                                    if (isset($Sample_files) && !empty($Sample_files)):
                                                                        if (intval($record->v_order_id) > LAST_ORDER):foreach ($Sample_files as $index => $Sample_file):
                                                                                ?>
                                                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                                                <?php
                                                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file);
                                                                                $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                                                ?>
                                                                                <div style="display: table;">
                                                                                    @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                    <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{ $generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                                                    @endif
                                                                                    <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index] }}" class='margin-right-10'>{{ $Sample_file_Names[$index] }}</a>
                                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 ))
                                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='sample' data-id='{{ $id }}' title="Remove Sample Image"><i class="fa fa-close"></i> Remove</a>
                                                                                    @endif
                                                                                </div>
                                                                                @endif
                                                                                <?php
                                                                            endforeach;
                                                                        else:
                                                                            foreach ($Sample_files as $index => $Sample_file):
                                                                                $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                                                ?>
                                                                                @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                                                                <?php
                                                                                //$generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                                                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                                                ?>
                                                                                <div style="display: table;">
                                                                                    @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                    @if($record->v_order_id > LAST_OLD_ORDER)
                                                                                    <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url}}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                                                    @endif
                                                                                    @endif
                                                                                    <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index] }}" class='margin-right-10'>{{ $Sample_file_Names[$index] }}</a>
                                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 ))
                                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='sample' data-id='{{ $id }}' title="Remove Sample Image"><i class="fa fa-close"></i> Remove</a>
                                                                                    @endif
                                                                                </div>
                                                                                @endif
                                                                                <?php
                                                                            endforeach;
                                                                        endif;
                                                                    endif;
                                                                    ?>
                                                                    @elseif($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)))

                                                                    <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadSampleImageFrm"  name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data">
                                                                        <input type="hidden" value="{{ $id }}" name="order_id" />
                                                                        <input type="hidden" value="sample" name="image_type" id='sample_image_type' />
                                                                        <input type="hidden" value="{{$vid}}" name='v_order_id' id="v_order_id" />
                                                                        <div class="sample_div">
                                                                            <div class="row static-info mb-20 sample_body" data-value="1" id="sample_body_1">
                                                                                <div class="col-md-2 value pl0 btn-select-file">
                                                                                    <button class="btn btn-outline-primary default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                                                    <span class="file-name"></span>
                                                                                    <input type="file" name="sample_image_file[]" id="sample_image_file_1" data-id="{{$record->v_order_id}}" class="required sample_image_file" style="display: none;">
                                                                                    <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_files_btn_1">Upload</button>
                                                                                </div>
                                                                                <div class="col-md-1">
                                                                                    <a class="btn btn-outline-primary btn-circle add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_1">
                                                                                        <i class="fa fa-plus"></i>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-xl-6 col-lg-12 mb-xl-5 mb-5 ">
                                                            <div class="d-flex b-skills">
                                                                <div class="">
                                                                    <h5>Vector File:</h5>
                                                                    <?php
                                                                    $Designer_files = [];
                                                                    $Designer_file_Names = [];
                                                                    if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                                                                        $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                                                                        $Designer_files = json_decode($record->design_files->v_designer_file);
                                                                        if (json_last_error() !== 0) {
                                                                            $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                                                                            $Designer_files[] = $record->design_files->v_designer_file;
                                                                        }
                                                                    }
                                                                    ?>
                                                                    @if(isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '' && !empty($Designer_files))
                                                                    <?php
                                                                    if (isset($Designer_files) && !empty($Designer_files)):
                                                                        if (intval($record->v_order_id) > LAST_ORDER):
                                                                            foreach ($Designer_files as $index => $Designer_file):
                                                                                ?>
                                                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                                                <?php
                                                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                                                                                $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index];
                                                                                ?>
                                                                                <div style="display: table;">
                                                                                    @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                    <a href="{{$generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                                                    <a href="{{ $download_url}}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                                    @else
                                                                                    <a href="{{ $download_url }}" download="{{ $download_url }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                                    @endif
                                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Vector File"><i class="fa fa-close"></i> Remove</a>
                                                                                    @endif
                                                                                </div>
                                                                                @endif
                                                                                <?php
                                                                            endforeach;
                                                                        else:
                                                                            foreach ($Designer_files as $index => $Designer_file):
                                                                                $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                                                                ?>
                                                                                @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file))
                                                                                <?php
                                                                                //$generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file, 'digitizer_exists');
                                                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index];
                                                                                ?>
                                                                                <div style="display: table;">
                                                                                    @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                    @if($record->v_order_id > LAST_OLD_ORDER)
                                                                                    <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                                                    @endif
                                                                                    <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                                    @else
                                                                                    <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                                    @endif
                                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Vector File"><i class="fa fa-close"></i> Remove</a>
                                                                                    @endif
                                                                                </div>
                                                                                @endif
                                                                                <?php
                                                                            endforeach;
                                                                        endif;

                                                                    endif;
                                                                    ?>
                                                                    @elseif($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)))
                                                                    <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadDesignerImageFrm" name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data">
                                                                        <input type="hidden" value="{{ $id }}" name="order_id" />
                                                                        <input type="hidden" value="degitized" name="image_type" id='designer_image_type' />
                                                                        <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                                                        <div class="designer_div">
                                                                            <div class="row static-info mb-20 designer_body" data-value="1" id="designer_body_1">
                                                                                <div class="col-md-2 value pl0 btn-select-file">
                                                                                    <button class="btn btn-outline-primary default filter-cancel btn-circle designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                                                    <span class="file-name"></span>

                                                                                    <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                                                    <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_dfiles_btn_1">Upload </button>
                                                                                </div>
                                                                                <div class="col-md-1">
                                                                                    <a class="btn btn-outline-primary btn-circle add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_1">
                                                                                        <i class="fa fa-plus"></i>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin' )
                                                @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                <?php
                                                $disabled = '';
                                                if ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file == null) || (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file == null)):
                                                    $disabled = 'disabled="disabled"';
                                                endif;
                                                ?>
                                                <div class="row mb-3">
                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                                        <div class="row static-info mb-20">
                                                            <div class="col-md-12 name pr0">
                                                                <a class="btn btn-primary margin-bottom-5 open-confirmation-popup approve_design" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Approved/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-check"></i> Approve Design </a> &nbsp;

                                                                @if($record->e_upfront_payment == '0')
                                                                <a class="btn btn-primary margin-bottom-5 open-confirmation-popup approve_allow_wo_payment" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Approved-Without-Payment/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-check" ></i> Approve And Allow Without Payment</a> &nbsp;
                                                                @endif

                                                                <a class="btn btn-primary btn-outline red margin-bottom-5 decline_design" href="#decline_design_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Decline/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-close"></i> Decline Design</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                @endif
                                                @endif
                                                @endif


                                                <?php
                                                $Sample_files = [];
                                                $Sample_file_Names = [];
                                                if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                                                    $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                                                    $Sample_files = json_decode($record->design_files->v_designer_sample_file);
                                                    if (json_last_error() !== 0) {
                                                        $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                                                        $Sample_files[] = $record->design_files->v_designer_sample_file;
                                                    }
                                                }
                                                $Designer_files = [];
                                                $Designer_file_Names = [];
                                                if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                                                    $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                                                    $Designer_files = json_decode($record->design_files->v_designer_file);
                                                    if (json_last_error() !== 0) {
                                                        $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                                                        $Designer_files[] = $record->design_files->v_designer_file;
                                                    }
                                                }
                                                ?>
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12 pb-3">
                                                        <div class="portlet blue-hoki box">
                                                            <div class="portlet-body">
                                                                @if (((isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '' && isset($Sample_files) && !empty($Sample_files))) && ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') && isset($Designer_files) && !empty($Designer_files)))
                                                                <!-- <div class="row">
                                                                    <div class="col-md-12 col-sm-12 pb-3">
                                                                        
                                                                        <table class="table table-striped table-bordered">
                                                                            <thead>
                                                                                <tr role="row" class="heading">
                                                                                    <th>Uploaded Sample File</th>
                                                                                    <th>Uploaded Vector File</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>
                                                                                        @if(isset($record->design_files->v_designer_sample_file) && isset($Sample_files) && !empty($Sample_files))
                                                                <?php
                                                                if (isset($Sample_files) && !empty($Sample_files)):
                                                                    if (intval($record->v_order_id) > LAST_ORDER):
                                                                        foreach ($Sample_files as $index => $Sample_file):
                                                                            ?>
                                                                                                                                                                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                                            <?php
                                                                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file);
                                                                            $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                                            ?>
                                                                                                                                                                                                    <div style="display: table;" class="mb-2">
                                                                                                                                                                                                        @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                                                                                                                                        <a href="{{ $generate_url }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url }}" style="width: 70px;" /></a>
                                                                                                                                                                                                        @endif
                                                                                                                                                                                                        <span class='mr-2'><a href="{{$generate_url }}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                    @endif
                                                                            <?php
                                                                        endforeach;
                                                                    else:
                                                                        foreach ($Sample_files as $index => $Sample_file):
                                                                            $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                                            ?>
                                                                                                                                                                                                    @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                                                            <?php
                                                                            $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                                            $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                                            ?>
                                                                                                                                                                                                    <div style="display: table;" class="mb-2">
                                                                                                                                                                                                        @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                                                                                                                                        <a href="{{ $generate_url }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url}}" style="width: 70px;" /></a>
                                                                                                                                                                                                        @endif
                                                                                                                                                                                                        <span class='mr-2'><a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                    @endif
                                                                            <?php
                                                                        endforeach;
                                                                    endif;

                                                                endif;
                                                                ?>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>
                                                                                        @if(isset($record->design_files->v_designer_sample_file) && isset($Designer_files) && !empty($Designer_files))
                                                                <?php
                                                                if (isset($Designer_files) && !empty($Designer_files)):
                                                                    foreach ($Designer_files as $index => $Designer_file):
                                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                                                                        ?>
                                                                                                                                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                                                                                                                                <div style="display: table;" class="mb-2">
                                                                                                                                                                    @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                                                                                                                    <a href="{{ $generate_url }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url }}" style="width: 70px;" /></a>
                                                                                                                                                                    @endif
                                                                                                                                                                    <span class='mr-2'><a href="{{ SITE_URL.'view-image/'.$Designer_file }}" download="{{ $Designer_file_Names[$index]}}">{{ $Designer_file_Names[$index] }}</a></span>
                                                                                                                                                                </div>
                                                                                                                                                                @endif
                                                                        <?php
                                                                    endforeach;
                                                                endif;
                                                                ?>
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div> -->
                                                                @if(!empty($totalDuration1[0]))
                                                                <div class="row mt-3 mb-5">
                                                                    <div class="col-12">
                                                                        <div class="statbox widget box box-shadow">
                                                                            <div class="widget-header">
                                                                                <h4>Uploaded files and timeline</h4>
                                                                            </div>
                                                                            <div class="widget-content widget-content-area vertical-pill">   
                                                                                <div class="row">
                                                                                    <div id="order_timeline" class="col-sm-6 col-12 col-md-10 ml-5">
                                                                                        <div class="row static-info pb-3">
                                                                                            @if(!empty($totalDuration1[0]))
                                                                                            <table class="table table-striped table-bordered table-hover dataTable">
                                                                                                <thead>
                                                                                                    <tr role="row" class="heading">
                                                                                                        <th >Files</th>
                                                                                                        <!-- <th >Comment</th> -->
                                                                                                        <th >Start Time</th>
                                                                                                        <th >End Time</th>

                                                                                                        <th >Total Time</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    @if(!empty($totalDuration1[0]))
                                                                                                <div style="display: table;">
                                                                                                    @foreach($totalDuration1 as $index1 => $total)
                                                                                                    <tr>
                                                                                                        <!-- <td>
                                                                                                        {{$total['v_firstname']}} {{$total['v_lastname']}}</td> -->
                                                                                                        <td>
                                                                                                            <?php
                                                                                                            $html = '';
                                                                                                            $Designer_files = [];
                                                                                                            $Designer_file_Names = [];
                                                                                                            if (isset($total['v_file']) && $total['v_file'] != '') {
                                                                                                                $Designer_file_Names = json_decode($total['v_file_name']);
                                                                                                                $Designer_files = json_decode($total['v_file']);
                                                                                                                if (json_last_error() !== 0) {
                                                                                                                    $Designer_file_Names[] = $total['v_file_name'];
                                                                                                                    $Designer_files[] = $total['v_file'];
                                                                                                                }
                                                                                                            }
                                                                                                            ?>
                                                                                                            @if(isset($Designer_files) && !empty($Designer_files))
                                                                                                            @foreach($Designer_files as $i => $Designer_file)
                                                                                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                                                                            <?php
                                                                                                            $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$i];
                                                                                                            $html .= ($i + 1) . '. ' . '<a href="' . $download_url . '">' . $Designer_file_Names[$i] . '</a><br/>';
                                                                                                            ?>
                                                                                                            @endif
                                                                                                            @endforeach
                                                                                                            <?php echo $html; ?>
                                                                                                            @endif
                                                                                                        </td>

                                                                                                                    <!-- <td >{{ $total['comment'] }}</td> -->
                                                                                                        @if($total['is_download'] == '1')
                                                                                                        <td >{{ date(' j F g:i A', strtotime(Controller::getTime($total['download_time'], '-330'))) }}</td>
                                                                                                        <td >{{date(' j F g:i A', strtotime(Controller::getTime($total['upload_time'], '-330'))) }}</td>
                                                                                                        <?php
                                                                                                        $remainingTime = Carbon::parse($total['upload_time'])->diff(Carbon::parse($total['download_time']))->format('%d:%H:%I');
                                                                                                        $Times = explode(":", $remainingTime);
                                                                                                        if (isset($Times) && !empty($Times)) {
                                                                                                            $days = ($Times[0] > 1) ? 'days' : 'day';
                                                                                                            $hours = ($Times[1] > 1) ? 'hrs' : 'hr';
                                                                                                            $minutes = ($Times[2] > 1) ? 'mins' : 'min';
                                                                                                        }
                                                                                                        $time_string = '';
                                                                                                        if ($Times[0] > 0) {
                                                                                                            $time_string = $Times[0] . ' ' . $days . ' ';
                                                                                                        }
                                                                                                        $remainingTime = $time_string . $Times[1] . ' ' . $hours . ' ' . $Times[2] . ' ' . $minutes;
                                                                                                        ?>
                                                                                                        <td>{{$remainingTime}}</td>
                                                                                                        @else 
                                                                                                        <td>-</td>
                                                                                                        <td>-</td>
                                                                                                        <td>-</td>
                                                                                                        @endif
                                                                                                    </tr>
                                                                                                    @endforeach
                                                                                                </div>
                                                                                                @endif
                                                                                                </tbody>
                                                                                            </table>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @endif
                                                                @endif

                                                                @if(((!empty($Designer_files) && $record->design_files->e_approved == 0 && $record->design_files->e_approved == 1 && $record->i_order_status_id == 5)) || $record->i_order_status_id == 6 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 && $record->design_files->e_approved == 0) || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 0) || $record->i_order_status_id == 8)
                                                                {{-- <div class="row static-info">
                                                                <div class="col-md-2 name pr0">
                                                                    Sample Image:
                                                                </div>
                                                                <div class="col-md-5 value pl0">
                                                                    @if(isset($record->design_files->v_designer_sample_file) && Storage::disk('local')->exists($record->design_files->v_designer_sample_file))
                            
                                                                    <div style="display: inline;">
                                                                        @if(in_array(strtolower(pathinfo($record->design_files->v_designer_file_name,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                        <a href="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image">
                                                                <img class="" src="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" />
                                                                </a>
                                                                @endif

                                                                <a href="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}" download="{{ $record->design_files->v_designer_sample_file_name }}">{{ $record->design_files->v_designer_sample_file_name }}</a>
                                                            </div>

                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="row static-info mb-20">
                                                        <div class="col-md-2 name pr0">
                                                            Digitized File:
                                                        </div>
                                                        <div class="col-md-5 value pl0">
                                                            @if(isset($record->design_files->v_designer_file) &&
                                                            Storage::disk('local')->exists($record->design_files->v_designer_file))
                                                            <a href="{{ ADMIN_URL }}order/download/designer-file/{{ $record->design_files->id }}" download="{{  $record->design_files->v_designer_file_name }}">{{ $record->design_files->v_designer_file_name }}</a>
                                                            @endif
                                                        </div>
                                                    </div> --}}
                                                    @else
                                                    @if($record->i_designer_id == auth()->guard('admin')->user()->id)
                                                    <div class="row mt-3 mb-5">
                                                        <div class="col-12">
                                                            <div id="upload_files" class="statbox widget box box-shadow">
                                                                <div class="widget-header">
                                                                    <h4>Upload Files</h4>
                                                                </div>
                                                                <div class="widget-content widget-content-area vertical-pill widget-boxs sample-digitized-files">
                                                                    <div class="row">
                                                                        <div class="col-md-12 col-sm-12 pb-3">
                                                                            <div class="portlet blue-hoki box">
                                                                                <div class="portlet-body">
                                                                                    <form role="form" method="post" class="form-horizontal" id="uploadDesignerFilesFrm" name="additionalCostFrm" onsubmit="return false;" enctype="multipart/form-data">
                                                                                        <input type="hidden" value="{{ $id }}" name="order_id" />
                                                                                        <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                                                                        <div class="">
                                                                                            <div class="row static-info mb-20">
                                                                                                <div class="col-md-2 name pr0">
                                                                                                    Files:
                                                                                                </div>
                                                                                                {{-- <div class="sample_div mb-0" data-total="1">
                                                                                                            <div class="col-md-2 value pl0 btn-select-file sample_body" data-value="1" id="sample_body_1">
                                                                                                                <button class="mb-2 btn btn-outline-primary sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                                                                                <span class="file-name"></span>
                                                                                                                <input type="file" name="sample_image_file[]" id="sample_image_file_1" class="required sample_image_file" style="display: none;">
                                                                                                                <div class="add_sample_image_div_1">
                                                                                                                    <a class="btn btn-outline-primary btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_1">
                                                                                                                    <i class="fa fa-plus"></i>
                                                                                                                    </a>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div> --}}
                                                                                                <div class="col-4 col-xl-4 col-lg-12 mb-xl-5 mb-5 ">
                                                                                                    <div class="d-flex b-skills sample-images">
                                                                                                        <div>
                                                                                                        </div>
                                                                                                        <div class="">
                                                                                                            <h5>Sample Image</h5>
                                                                                                            <div class="row static-info mb-20"> 
                                                                                                                <div class="sample_div mb-0" data-total="1">
                                                                                                                    <div class="col-md-2 value pl0 btn-select-file sample_body" data-value="1" id="sample_body_1">
                                                                                                                        <button class="mb-2 btn btn-outline-primary sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                                                                                        <span class="file-name"></span>
                                                                                                                        <input type="file" name="sample_image_file[]" id="sample_image_file_1" class="required sample_image_file" style="display: none;">
                                                                                                                        <div class="add_sample_image_div_1">
                                                                                                                            <a class="btn btn-outline-primary btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_1">
                                                                                                                                <i class="fa fa-plus"></i>
                                                                                                                            </a>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-4 col-xl-4 col-lg-12 mb-xl-5 mb-5 ">
                                                                                                    <div class="d-flex b-skills sample-images">
                                                                                                        <div>
                                                                                                        </div>
                                                                                                        <div class="">
                                                                                                            <h5>Vector File</h5>
                                                                                                            <div class="row static-info mb-20">
                                                                                                                <div class="designer_div mb-0" data-total="1">
                                                                                                                    <div class="col-md-2 value pl0 btn-select-file designer_body" data-value="1" id="designer_body_1">
                                                                                                                        <button class="mb-2 btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                                                                                        <span class="file-name"></span>

                                                                                                                        <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                                                                                        <div class="add_designer_image_div_1">
                                                                                                                            <a class="btn btn-outline-primary btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_1">
                                                                                                                                <i class="fa fa-plus"></i>
                                                                                                                            </a>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                        {{-- <div class="">
                                                                                                    <div class="row static-info mb-20">
                                                                                                        <div class="col-md-2 name pr0">
                                                                                                            Vector File:
                                                                                                        </div>
                                                                                                        <div class="designer_div" data-total="1">
                                                                                                            <div class="col-md-2 value pl0 btn-select-file designer_body" data-value="1" id="designer_body_1">
                                                                                                                <button class="mb-2 btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                                                                                <span class="file-name"></span>

                                                                                                                <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                                                                                <div class="add_designer_image_div_1">
                                                                                                                    <a class="btn btn-outline-primary btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_1">
                                                                                                                    <i class="fa fa-plus"></i>
                                                                                                                    </a>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div> --}}

                                                                                        <div class="row static-info mb-20">
                                                                                            <div class="col-md-2 name pr0">
                                                                                                Order Status :
                                                                                            </div>
                                                                                            <div class="col-md-6 value pl0">
                                                                                               <!--  <select class="form-control form-filter input-sm" id="i_order_status"
                                                                                                        name="i_order_status" old-value="{{ $record->i_order_status_id }}"
                                                                                                        style="width: 150px;"> -->
                                                                                                <!-- <option value="5" {{ $record->i_order_status_id == '5' ? 'selected=""' : '' }}>In-Process</option> -->
                                                                                                <!-- <option value="8" {{ $record->i_order_status_id == '8' ? 'selected=""' : '' }}>Ready for Review</option>
                                                                                            </select> -->

                                                                                                <div class="row ">
                                                                                                    <div class="col-6">
                                                                                                        <div class="n-chk">
                                                                                                            <label class="new-control new-radio radio-primary main-group">
                                                                                                                <input type="radio" class="new-control-input switch required-one" id="send_to_qc" name="i_order_status" old-value="{{ $record->i_order_status_id }}" placeholder="Order status" value="8" groupid="Order status" checked="">
                                                                                                                <span class="new-control-indicator"></span>Ready for Review
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row static-info mt-3">
                                                                                            <div class="col-md-2 name pr0">
                                                                                                &nbsp;
                                                                                            </div>
                                                                                            <div class="col-md-5 value pl0">
                                                                                                <div class="progress br-30 progress-upload-vector-design hide">
                                                                                                    <div class="progress-bar bg-info progress-bar-animated" id="progress-bar-vector-animated" role="progressbar" style="width: 0%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">0%</div>
                                                                                                    </div>
                                                                                                    <button type="submit" class="btn btn-primary blue-madison button-next mt-3" id="uplaod_designer_files_button"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm uplaod_designer_vector_files_loader" style="width:1rem;height:1rem"></div>Upload </button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-3 mb-5">
                                            <div class="col-12">
                                                <div class="statbox widget box box-shadow">
                                                    <div class="widget-header">
                                                        <h4>Order Logs</h4>
                                                    </div>
                                                    <div class="widget-content widget-content-area vertical-pill">   
                                                        <div class="row">
                                                            <div id="order_logs" class="col-sm-10 col-12 ml-5">
                                                                <!-- <h3 class="designer-heading">Order Logs</h3> -->
                                                                <div class="row static-info pb-3">
                                                                    @if( in_array(auth()->guard('admin')->user()->e_user_type, ['Admin','Designer','Support','Sampling User','Quality Control']))
                                                                    <div class="timeline-line">
                                                                        @if(count($record->order_logs) > 0)
                                                                        {{-- @foreach($record->order_logs as $v)
                                                                            <div class="item-timeline">
                                                                                <div class="t-dot t-dot-primary">
                                                                                </div>
                                                                                <div class="t-text">
                                                                                    <p>{!! $v->v_message !!}</p>
                                                                                    <p class="t-time">{{ \Carbon\Carbon::parse($v->created_at)->format('g:i A j F, Y')}}</p>
                                                                    </div>
                                                                </div>
                                                                @endforeach --}}
                                                                @include('admin.elements.order_layouts.order_logs')
                                                                @else
                                                                <div style="text-align: center;">No logs found.</div>
                                                            @endif
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if(auth()->guard('admin')->user()->e_user_type == 'Designer')
                            <div class="row mt-3 mb-5" id="order_chat_div" style={{$designerComment <= 0 ? "display:none" : ""}}>
                                 <div class="col-12">
                                                                               <div class="statbox widget box box-shadow">
                                                                                   <div class="widget-header">
                                                                                       <h4>Chat</h4>
                                                                                   </div>
                                                                                   <div class="widget-content widget-content-area vertical-pill">  
                                                                                       <div class="row">
                                                                                           <div id="order_chat" class="col-sm-10 col-12 ml-5">
                                                                                               <div class="chat-section layout-top-spacing pb-3">
                                                                                                   <div class="chat-system">
                                                                                                       <div class="chat-box">
                                                                                                           @if(auth()->guard('admin')->user()->e_user_type == 'Designer')
                                                                                                           @include('admin.orders.order_discussion', ['from' => 'Designer'])
                                                                                                           @endif
                                                                                                       </div>
                                                                                                   </div>
                                                                                               </div>
                                                                                           </div>
                                                                                       </div>
                                                                                   </div>
                                                                               </div>
                                                                           </div>
                                                                       </div>
                                                                       @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<script>
    var attachmentFiles = [];
    var designerUnreadCount = '<?php echo $designerUnreadCount; ?>';
    var chatSectionShow = '<?php echo $designerComment; ?>';
    $(document).ready(function () {
    @if (Session:: has('success-message'))
            toastr.success('{{ Session::get("success-message") }}', 'Success!');
    @endif

            @if (Session::has('error-message'))
            toastr.error('{{ Session::get("error-message") }}', 'error!');
    @endif

            VectorOrderDetailPage.init();
    $("#open-order-history").click(function(){

    if ($("#order-history").is(":hidden")) {
    $("#order-history").slideDown("slow");
    } else {
    $("#order-history").slideUp("slow");
    }

    });
    $('#privateNoteFrm').on('submit', function(){
    if (form_valid('#privateNoteFrm')) {
    var estimated_price = $('#privateNoteFrm #private_note').val();
    var postData = $("#privateNoteFrm").serialize();
    $('#private_note_btn').attr('disabled', 'disabled');
    $.post(ADMIN_URL + 'order/update-private-note', postData, function (data) {
    if (data.msg == 'TRUE') {
    $('#privateNoteFrm #private_note').val(data.private_note)
            $('#private_note_btn').removeAttr('disabled');
    toastr.success('Private note saved.', 'Success!');
    setTimeout(function () {
    //    window.location.href = window.location.href;
    }, 1000);
    } else {
    toastr.error('Please try again later.', 'Error!');
    }
    $('#private_note_btn').removeAttr('disabled');
    }).fail(function (response) {
    $('#private_note_btn').removeAttr('disabled');
    toastr.error('Please try again later.', 'Error!');
    });
    }
    return false;
    });
    $('#frmRefund').submit(function() {
    var order_id = $('#refund_order_id').val();
    var amount = $("#refund_amount").val();
    var order_price = $('#order_price').val();
    var refund_amt = $("#refund_amt").val();
    if (amount >= (order_price - refund_amt)) {
    $("#refund_amount").after('<span id="refund_payment_error" class="help-block help-block-error">Please enter valid refund amount.</span>');
    return false;
    }
    if (form_valid('#frmRefund')) {

    $('#refund_payment').find('button').attr('disabled', 'disabled');
    $('#send_decline_design_remark').text('Sending...');
    var postData = $("#frmRefund").serialize();
    $.post(ADMIN_URL + 'orders/refund-amount/' + order_id, postData, function(data) {
    $('#refund_payment').find('button').removeAttr('disabled');
    $('#send_decline_design_remark').text('Send');
    if ($.trim(data) == 'TRUE') {
    $('#refund_payment').modal('toggle');
    toastr.success('Refund successfully.', 'Success!');
    setTimeout(function(){window.location.reload(); }, 200);
    } else if ($.trim(data) == 'UNATHORIZED'){
    toastr.error('You are not authorized to access this page.', 'Error!');
    } else if ($.trim(data) != 'FALSE' && $.trim(data) != ''){
    toastr.error($.trim(data), 'Error!');
    } else {
    toastr.error('Please try again later.', 'Error!');
    }
    });
    }
    });
    $('.order-discussion #chat').animate({ scrollTop: $('.order-discussion #chat').prop("scrollHeight") }, 500);
    $('#msg_send_btn').click(function (e) {
    e.preventDefault();
    var message_text = $('#message_text').val();
    $('#msg_send_btn').attr('disabled', 'disabled');
    if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {
    var postData = new FormData();
    for (var i = 0, len = attachmentFiles.length; i < len; i++) {
    postData.append("attachments[]", attachmentFiles[i].file);
    }
    postData.append("message_text", message_text);
    postData.append("order_id", '{{ $id }}');
    postData.append("page_type", 'Order');
    $.ajax({
    url: '{{ ADMIN_URL }}order/send-comment',
            data: postData,
            processData: false,
            contentType: false,
            type: "POST",
            success: function (data) {
            if (data == 'FALSE') {
            toastr.error('Please try again later.', 'Error!');
            } else {
            attachmentFiles = [];
            $('#image_attachment_input').val('');
            $('#image_upload_preview').html('');
            if ($('#order-comment-' + data.id).length == 0) {
            var attachmentHtml = '';
            if (data.attach_html !== '' && data.attach_html.length > 0) {
            attachmentHtml += '<div class="attachments margin-top-5">';
            $.each(data.attach_html, function (index, val) {
            attachmentHtml += data.attach_html[index];
            });
            /*$.each(data.attachments, function (index, val) {
             var result = val.split('/');
             if (val != '' && result.length > 1) {
             
             var fileName = result[result.length - 1];
             var result1 = fileName.split('.');
             if (result1.length > 1) {
             var fileExt = result1[result1.length - 1].toLowerCase();
             if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {
             attachmentHtml += '<a href="' + val + '" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="' + val + '" style="width: 50px;margin-right: 5px;" /></a>';
             } else {
             attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
             }
             }
             }
             });*/
            attachmentHtml += '</div>';
            }

            var html = '<li class="me" id="order-comment-' + data.id + '"> \
                                                    <div class="entete"> \
                                                        <h2 class="no-margin">You</h2> \
                                                        <h3 class="no-margin">' + data.created_at + '</h3> \
                                                    </div>\
                                                    ' + (data.v_comments !== null && data.v_comments != '' ? '<div class="message">' + nl2br(data.v_comments) + '</div>' : '') + ' \
                                                    ' + attachmentHtml + ' \
                                                </li>';
            $('.order-discussion #chat').append(html);
            $('.order-discussion #chat').animate({ scrollTop: $('.order-discussion #chat').prop("scrollHeight") }, 500);
            }

            $('#message_text').val('');
            $('#msg_send_btn').removeAttr('disabled');
            }
            },
            error: function (data) {
            // alert("ERROR - " + data.responseText);
            }
    });
    } else {
    $('#message_text').focus();
    }

    });
//    $('#reopen_order').click(function () {
//    var url = $(this).attr('data-href');
//    bootbox.confirm('Are you sure you want to reopen this order? ', function (confirmed) {
//    if (confirmed) {
//    window.location.href = url
//    }
//    });
//    });

    $('#cancel_reopen_order').click(function () {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to cancel edit request order? ', function (confirmed) {
    if (confirmed) {
    window.location.href = url
    }
    });
    });
    $('.open-confirmation-popup').click(function () {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
    if (confirmed) {
    window.location.href = url
    }
    });
    });
    $('#frmReopenOrderRemark').submit(function() {
    var remark = $('#reopen_remark').val();
    var order_id = $('#reopen_order').data('id');
    if (form_valid('#frmReopenOrderRemark')) {
    $('#reopen_order_modal').find('button').attr('disabled', 'disabled');
    $('#send_reopen_order_remark').text('Sending...');
    var postData = $("#frmReopenOrderRemark").serialize();
    $.post(ADMIN_URL + 'order/reopen-order', postData, function(data) {
    $('#reopen_order_modal').find('button').removeAttr('disabled');
    $('#send_reopen_order_remark').text('Send');
    if ($.trim(data) == 'TRUE') {
    $('#reopen_order_modal').modal('toggle');
    toastr.success('Edit requested', 'Success!');
    setTimeout(function(){window.location.reload(); }, 200);
    } else if ($.trim(data) == 'UNATHORIZED'){
    toastr.error('You are not authorized to access this page.', 'Error!');
    } else {
    toastr.error('Please try again later.', 'Error!');
    }
    });
    }

    });
    $(document).on('click', '.remove_sample', function(){
    var image_no = $(this).attr('rel');
    var url = $(this).data('href');
    var order_id = $(this).data('id');
    console.log(order_id);
    var image_type = $(this).data('type');
    bootbox.confirm('Are you sure you want to do this? ', function(confirmed) {
    if (confirmed) {
    console.log(url, order_id, image_type);
    $.post(url, {'order_id':order_id, 'image_type':image_type, 'image_no':image_no}, function(data) {
    if (data == 'FALSE') {
    toastr.error('Please try again later.', 'Error!');
    } else {
    window.location.reload();
    }
    });
    return false;
    }
    });
    });
    var total_sample = $(document).find('.sample_body').length;
    var total_desginer = $(document).find('.designer_div').length;
    if (total_sample > 0 || total_desginer > 0){
    $('.approve_design').attr('disabled', 'disabled');
    $('.approve_allow_wo_payment').attr('disabled', 'disabled');
    $('.decline_design').attr('disabled', 'disabled');
    }

    $(document).on('submit', '.uploadImageFrm', function (event) {
    event.preventDefault();
    var ajaxData = new FormData();
    var form_id = $(this).attr('id');
    var order_id = $('#order_id').val();
    var v_order_id = $('#v_order_id').val();
    ajaxData.append('order_id', order_id);
    ajaxData.append('v_order_id', v_order_id);
    if (form_valid('#' + form_id)) {
    var btn_id = $('.upload_files_btn').attr('id');
    $('#' + btn_id).attr('disabled', 'disabled');
    if (form_id == 'uploadSampleImageFrm'){
    var image_type = $('#sample_image_type').val();
    ajaxData.append('image_type', image_type);
    $.each($("input[name^='sample_image_file[]']"), function(j, obj) {
    $.each(obj.files, function(i, file){
    ajaxData.append('file[' + j + ']', file)
    })
    });
    } else if (form_id == 'uploadDesignerImageFrm'){
    var image_type = $('#designer_image_type').val();
    ajaxData.append('image_type', image_type);
    $.each($("input[name^='designer_file[]']"), function(j, obj) {
    $.each(obj.files, function(i, file){
    ajaxData.append('file[' + j + ']', file)
    })
    });
    }
    $.ajax({
    type: "POST",
//            enctype: 'multipart/form-data',
            url: ADMIN_URL + 'order/upload-new-files',
            data: ajaxData,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
            if (data == 'TRUE') {
            toastr.success('Files uploaded.', 'Success!');
            $('.approve_design').removeAttr('disabled');
            $('.approve_allow_wo_payment').removeAttr('disabled');
            $('.decline_design').removeAttr('disabled');
            setTimeout(function () {
            window.location.reload();
            }, 1000);
            } else {
            toastr.error('Please try again later.', 'Error!');
            }
            $('#upload_files_btn').removeAttr('disabled');
            },
            error: function (e) {
            $('#upload_files_btn').removeAttr('disabled');
            toastr.error('Please try again later.', 'Error!');
            }
    });
    }
    return false
    });
    $('#frmDeclineDesignRemark').submit(function() {
    var order_id = $('#d_order_id').val();
    if (form_valid('#frmDeclineDesignRemark')) {
    $('#decline_design_modal').find('button').attr('disabled', 'disabled');
    $('#send_decline_design_remark').text('Sending...');
    var postData = $("#frmDeclineDesignRemark").serialize();
    $.post(ADMIN_URL + 'order/design-check/Decline/' + order_id, postData, function(data) {
    $('#decline_design_modal').find('button').removeAttr('disabled');
    $('#send_decline_design_remark').text('Send');
    if ($.trim(data) == 'TRUE') {
    $('#decline_design_modal').modal('toggle');
    toastr.success('Design declined.', 'Success!');
    setTimeout(function(){window.location.reload(); }, 200);
    } else if ($.trim(data) == 'UNATHORIZED'){
    toastr.error('You are not authorized to access this page.', 'Error!');
    } else {
    toastr.error('Please try again later.', 'Error!');
    }
    });
    }
    });
    $('.edit-estimated-price-btn').on('click', function(){
    $(document).find('.estimated-price').addClass('hide');
    $(document).find('.edit-estimated-price').removeClass('hide');
    });
    $('#estimatedPriceFrm').on('submit', function(){
    if (form_valid('#estimatedPriceFrm')) {

    var estimated_price = $('#estimatedPriceFrm #estimated_price').val();
    if ($('#estimatedPriceFrm #estimated_price').val() <= 0) {
    toastr.error('Please try again later.', 'Error!');
    return false;
    } else {
    var old_estimated_price = $('#estimatedPriceFrm #estimated_price').attr('old-value');
    if (estimated_price != old_estimated_price) {
    var postData = $("#estimatedPriceFrm").serialize();
    $('#estimated_price_submit').attr('disabled', 'disabled');
    $.post(ADMIN_URL + 'order/update-estimated-price', postData, function (data) {
    if (data.msg == 'TRUE') {
    $(document).find('.estimated-price-value').text('$' + data.estimated_price);
    $(document).find('.estimated-price').removeClass('hide');
    $(document).find('.edit-estimated-price').addClass('hide');
    $('#estimated_price_submit').removeAttr('disabled');
    toastr.success('Estimated price saved.', 'Success!');
    setTimeout(function () {
    //    window.location.href = window.location.href;
    }, 1000);
    } else {
    toastr.error('Please try again later.', 'Error!');
    }
    $('#estimated_price_submit').removeAttr('disabled');
    }).fail(function (response) {
    $('#estimated_price_submit').removeAttr('disabled');
    toastr.error('Please try again later.', 'Error!');
    });
    } else {
//    toastr.error('Please change Estimated price before click on the submit button.', 'Error!');
    $(document).find('.estimated-price').removeClass('hide');
    $(document).find('.edit-estimated-price').addClass('hide');
    }
    }
    }
    return false
    });
    $(document).on('click', '.quotation_image_file_button', function () {
    var div_id = $(this).parents('.quotation_body').attr('data-value');
    $('#quotation_image_file_' + div_id).trigger('click');
    });
    $(document).on('change', '.quotation_image_file', function() {
    var div_id = $(this).parents('.quotation_body').attr('data-value');
    var file = this.files[0];
    if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
    $(this).closest('div').find('.help-block-error').remove();
    $(this).closest('div').find('.file-name').text(file.name);
    } else {
    $(this).closest('div').find('.file-name').text('');
    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
    return false;
    }
    });
    $(document).on('click', '.add_quotation_image_div', function(){
    var div_id = $(this).parents('.quotation_body').attr('data-value');
    var total_allow_count = '<?php echo (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer') ? TOTAL_FILE_UPLOAD_ALLOW : TOTAL_FILE_UPLOAD_ALLOW_OTHER; ?>';
    if (div_id < total_allow_count) {
    var num = parseInt(div_id) + 1;
    var html = '<div class="row static-info quotation_body" data-value="' + num + '" id="quotation_body_' + num + '">' +
            '<div class="col-md-3 name"></div>' +
            '<div class="col-md-7 value quotation_body_' + num + '">' + '<button class="btn btn-sm default filter-cancel btn-circle quotation_image_file_button" id="quotation_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
            '<span class="file-name"></span>' +
            '<input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_' + num + '" style="display: none;">' +
            '</div>' +
            '<div class="col-md-1">' +
            '<a class="btn blue-madison btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_' + num + '">' +
            '<i class="fa fa-plus"></i>' +
            ' </a>' +
            '</div>' +
            '</div>';
    $(this).parents('.quotation_div').append(html);
    $('#add_quotation_image_div_' + div_id).remove();
    }
    });
    });
    $(document).ready(function () {
    $('#Restore_order').click(function (e) {
    var url = $(this).attr('data-href');
    bootbox.confirm("Are you sure you want to Restore this record?", function(result){
    if (result){
    window.location.href = url;
    }
    });
    });
    $(window).scroll(function() {
    var hT = $('#order_chat_div').offset().top,
            hH = $('#order_chat_div').outerHeight(),
            wH = $(window).height(),
            wS = $(this).scrollTop();
    //console.log(designerUnreadCount);
    if (designerUnreadCount > 0){
    if (wS > (hT + hH - wH)){
    designerUnreadCount = 0;
    $.ajax({
    type: "post",
            url: "{{ ADMIN_URL }}order/designer-chat-read",
            data: {'id': '{{ $record->id }}'},
            success: function (response) {
            $('#designerUnreadCounterShow').html(designerUnreadCount);
            }
    });
    }
    }
    });
    });
</script>

@stop
