<?php 
use \App\Http\Controllers\Controller; ?>
<div class="row">
    <div class="col-md-12  col-sm-12">
        <div class="portlet blue-hoki box">

            <div class="portlet-body">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="table-responsive">
                        <table class="table table-striped table-bordered dataTable">
                            <thead>
                                <tr>
                                    <th>Date/time</th>
                                    <th>Status </th>
                                    <th>User</th>
                                    <th style="width: 25%;">File </th>
                                    <th>Comment/Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $order_log_count = 0; ?>
                                @foreach($record->order_logs->whereIn('show_user_type',[auth()->guard('admin')->user()->e_user_type,null])->whereIn('show_user_id',[auth()->guard('admin')->user()->id,null]) as $val)
                                <?php $order_log_count++; ?>
                                <tr>
                                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                        <td>{{ date(' j F, Y g:i A', strtotime(Controller::getTime($val->created_at, $record->customer->timezone))). ' ('.$record->customer->timezone_string. ')'}} 
                                            @if($record->customer->timezone_string != 'IST')
                                            <br>
                                            {{ date(' j F, Y g:i A', strtotime(Controller::getTime($val->created_at, '-330'))). ' (IST)'}}
                                            @endif
                                        </td>
                                    @else
                                        <td width='22%'>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at)->format('m-d-Y H:i') }}</td>
                                    @endif
                                    <td>{{ $val->status }}</td>
                                    <td>@if($val->e_user_type == 'Customer')
                                            <?php $hashids =  new Hashids\Hashids(); ?>
                                            <a href= "{{ADMIN_URL}}customer/view/{{ $hashids->encode($val->user_id)}}">{{Controller::getUserId( $val->e_user_type,$val->user_id)}} </a> <br>{{$val->e_user_type }}
                                        @else
                                            {{Controller::getUserId($val->e_user_type,$val->user_id)}} <br>{{$val->e_user_type }}
                                        @endif
                                    </td>
                                    <?php
                                        $Designer_files = [];
                                        $Designer_file_Names = [];
                                        if (isset($val->v_file) && $val->v_file != '') {
                                            $Designer_file_Names = json_decode($val->v_file_name);
                                            $Designer_files = json_decode($val->v_file);
                                            if (json_last_error() !== 0) {
                                                $Designer_file_Names[] = $val->v_file_name;
                                                $Designer_files[] = $val->v_file;
                                            }
                                        }
                                    ?>
                                    <td class="file-order-logs">
                                    <?php
                                    if (isset($Designer_files) && !empty($Designer_files)):
                                        if ($record->is_cart_order == '1'):
                                            if(Storage::disk('s3')->exists(DESIGN_PATH.'/'.$Designer_files[0])):
                                                $file_ext = strtolower(pathinfo($Designer_files[0], PATHINFO_EXTENSION));
                                                $filename = $Designer_file_Names[0];
                                                $download_url = SITE_URL . 'get-design-image/'. $Designer_files[0] . '/' . $filename;
                                                ?>
                                                <a href="{{ $download_url }}" download="{{ $filename }}" class='margin-right-10'>{{$filename}}</a>
                                                <?php
                                            endif;
                                        else:
                                            if (intval($record->v_order_id) > LAST_ORDER):
                                                foreach ($Designer_files as $index => $Designer_file):
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                        <?php
                                                        //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                                                        $download_url = (!empty($Designer_file_Names) ? SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index] : '');
                                                        $fileName = (!empty($Designer_file_Names) ? $Designer_file_Names[$index] : '');
                                                        ?>
                                                        <div class="mb-2">
                                                            @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                            <a href="{{$generate_url}}" class="fancybox-button" data-rel="fancybox-button-logs" data-fancybox="image"><img class="" src="{{$generate_url }}" width="50" height="50" /></a>
                                                            <a href="{{ $download_url}}" download="{{ $fileName }}" class='margin-right-10'>{{ $fileName }}</a><br>
                                                            @else
                                                            <a href="{{ $download_url }}" download="{{ $fileName }}" class='margin-right-10'>{{ $fileName }}</a>
                                                            @endif
                                                        </div>
                                                    @elseif(Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $Designer_file))
                                                        <?php
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file, 'monthly');
                                                        $download_url = SITE_URL . 'get-pdf/' . $Designer_file . '/'.$Designer_file_Names[$index];
                                                        $fileName = (!empty($Designer_file_Names) ? $Designer_file_Names[$index] : '');
                                                        ?>
                                                        <a href="{{ $download_url }}" download="{{ $fileName }}" class='margin-right-10'>{{$fileName}}</a>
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
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                                                    $download_url = (!empty($Designer_file_Names) ? SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index] : '');
                                                    $fileName = (!empty($Designer_file_Names) ? $Designer_file_Names[$index] : '');
                                                    ?>
                                                    <div>
                                                        @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                        @if($record->v_order_id > LAST_OLD_ORDER)
                                                        <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button-logs" data-fancybox="image"><img class="" src="{{$generate_url }}" width="50" height="50" /></a><br>
                                                        @endif
                                                        
                                                        <a href="{{ $download_url}}" download="{{ $fileName }}" class='margin-right-10'>{{ $fileName }}</a><br>
                                                        @else
                                                        <a href="{{ $download_url }}" download="{{ $fileName }}" class='margin-right-10'>{{ $fileName }}</a>
                                                        @endif
                                                    </div>
                                                    @elseif(Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $Designer_file))
                                                        <?php
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['invoice_url'], 'monthly');
                                                        $download_url = SITE_URL . 'get-pdf/' . $Designer_file . '/'.$Designer_file_Names[$index];
                                                        $fileName = (!empty($Designer_file_Names) ? $Designer_file_Names[$index] : '');
                                                        ?>
                                                        <a href="{{ $download_url }}" download="{{ $fileName }}" class='margin-right-10'>{{ $fileName }}</a>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            endif;
                                        endif;
                                    endif;
                                    ?>
                                  </td>
                                    {{-- <td>{!! $val->v_message !!}</td> --}}
                                    <td><?php echo ($val->v_message != '' && $val->v_message != null ) ? ((strlen($val->v_message) > 100) ? substr(nl2br($val->v_message),0,100).' <a class="read-more-show hide_content" data-id="'.$val->id.'" href="javascript:;" data-toggle="modal"  style="color: #007bff;">View more</a>' : substr(nl2br($val->v_message),0,100)) : '';  ?></td>
                                </tr>
                                @endforeach
                                @if($order_log_count == 0)
                                <tr>
                                    <td style="text-align: center;" colspan="5">No records found</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">COMMENT/REMARK</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
            </div>
            <div class="modal-footer">
                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                {{-- <a type="button" href="javascript:;" id="reply_message" edit-url="' . ADMIN_URL . 'contact_us/reply/' . $hashids->encode($val->id) . '" rel="' . $hashids->encode($val->id) . '" class="btn btn-primary reply_message_popup_button" title="Reply">Replay</a> --}}
            </div>
        </div>
    </div>
</div>  

<script>
    $(document).on("click", ".read-more-show", function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            
            $.ajax({
                type: "post",
                url: ADMIN_URL + "order-logs/get-message",
                data: {'id': id},
                success: function (response) {
                    if(response == 'FALSE'){

                    }
                    else{
                        $('#message-body').html(nl2br(response.v_message));
                        $('#messagebox').modal('show');
                    }
                }
            });
        });
</script>