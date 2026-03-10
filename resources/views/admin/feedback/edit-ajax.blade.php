
<div class="table-responsive mb-4">
    <div class="widget-content underline-content">
                <form  action="{{ action('Admin\FeedbackController@anyEdit', ['id'=> $id]) }}" class="form-horizontal" id="frmEdit" method="POST" enctype="multipart/form-data">
                    <input type="hidden" value="{{ action('Admin\NewsController@getIndex') }}" name="redirect_url" id="redirect_url">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Feedback Type</label>
                            <div class="n-chk">
                                <label class="new-control new-radio radio-primary main-group">
                                    <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="star-rating" data-fouc="" {{isset($record->feedback_type) && $record->feedback_type == 'star-rating' ? 'checked="checked"' : ''}}>
                                    <span class="new-control-indicator"></span>Rating - Star
                                </label>
                            </div> 
                            <div class="n-chk">
                                <label class="new-control new-radio radio-primary main-group">
                                    <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="muticheck" data-fouc="" {{isset($record->feedback_type) && $record->feedback_type == 'muticheck' ? 'checked="checked"' : ''}}>
                                    <span class="new-control-indicator"></span>Multi Check
                                </label>
                            </div> 
                            <div class="n-chk">
                                <label class="new-control new-radio radio-primary main-group">
                                    <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="mcq" data-fouc="" {{isset($record->feedback_type) && $record->feedback_type == 'mcq' ? 'checked="checked"' : ''}}>
                                    <span class="new-control-indicator"></span>Multiple Choice Questions
                                </label>
                            </div>

                            @if ($errors->has('feedback_type'))
                            <span class="help-block help-block-error" >{{ $errors->first('feedback_type') }}</span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="inputAddress" class="control-label "> Question </label>
                            <textarea class="form-control input-icon text_area" name="question" placeholder="Description" id="question">{{ $record->question }}</textarea>
                        </div>
                        <div class="form-group {{isset($record->feedback_type) && $record->feedback_type == 'star-rating' ? 'hide' : ''}}" id="feedback-values-div-edit">
                            <label for="inputAddress" class="control-label ">Values <span class="text-danger"> *</span></label>
                            <?php $mcq_values = isset($record->mcq_values) ? json_decode( $record->mcq_values ) : '' ?>
                            <div class="row">
                                <div class="col-6">
                                    <input type="text" class="form-control input-icon feedback_values mb-1" name="feedback_values[]" placeholder="Option 1" id="option_1" value="{{isset($mcq_values[0]) ? $mcq_values[0] : ''}}" />
                                    <input type="text" class="form-control input-icon feedback_values" name="feedback_values[]" placeholder="Option 2" id="option_2" value="{{isset($mcq_values[1]) ? $mcq_values[1] : ''}}" />
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control input-icon mb-1 feedback_values" name="feedback_values[]" placeholder="Option 3" id="option_3" value="{{isset($mcq_values[2]) ? $mcq_values[2] : ''}}" />
                                    <input type="text" class="form-control input-icon feedback_values" name="feedback_values[]" placeholder="Option 4" id="option_4" value="{{isset($mcq_values[3]) ? $mcq_values[3] : ''}}" />
                                </div>
                            </div>
                            @if ($errors->has('mcq_values'))
                            <span class="help-block help-block-error" >{{ $errors->first('mcq_values') }}</span>
                            @endif
                        </div>
                        <div class="is_for_all_div">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="inputAddress" class="control-label "> Customers <span class="text-danger"> *</span></label>
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="n-chk">
                                                    <label class="new-control new-checkbox checkbox-primary">
                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '1' ? 'checked="checked"' : ''}}>
                                                        <span class="new-control-indicator"></span>All customer
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-8">
                                                <div class="n-chk">
                                                    <label class="new-control new-checkbox checkbox-primary">
                                                        <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '0' ? 'checked="checked"' : ''}}>
                                                        <span class="new-control-indicator"></span>Individual customer
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($errors->has('order_type'))
                                        <span class="help-block help-block-error" >{{ $errors->first('order_type') }}</span>
                                        @endif 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group customer_list {{isset($record->is_for_all) &&  $record->is_for_all == "1" ? 'hide' : ''}}">
                                <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                <input type="hidden" name="for" value="News" id="request_for">
                                <input type="hidden" value="{{$customer_ids}}" id="customer_ids"/>
                                <div class="customers-boxs">
                                    <select class="selectpicker form-control {{isset($record->customer_id) &&  $record->customer_id != null ? 'required' : ''}}" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                        <?php
                                        $customers_id = json_decode($customer_ids);
                                        ?>
                                        @if(isset($customers)&&!empty($customers))
                                            @foreach($customers as $val)
                                            <option value="{{$val->enc_id}}" <?php echo (in_array($val->enc_id, $customers_id)) ? 'selected="selected"' : ''; ?>><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <!-- <button type="button" class="btn btn-primary multiselect-toggle-selection-button">Select All</button> -->
                                    @if ($errors->has('customers'))
                                        <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                       
                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Start Date <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control input-icon required d_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date" value="{{ strtotime($record->end_date) > 0 ? date('m/d/Y', strtotime($record->start_date)) : ''}}" autocomplete="off"/>
                            @if ($errors->has('start_date'))
                            <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Expiry Date</label>
                            <input type="text" class="form-control input-icon d_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($record->end_date) > 0 ? date('m/d/Y', strtotime($record->end_date)) : ''}}" autocomplete="off"/>
                        </div>

                        {{-- <div class="form-group">
                            <label for="inputAddress" class="control-label">Redirect Link</label>
                            <input type="text" class="form-control input-icon" name="image_link" placeholder="Redirect Link" id="image_link" value="{{$image_link}}"/>
                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Redirected to this link if clicked on this image.</p>
                        </div> --}}

                        <!-- <div class="form-group">
                            <label for="inputAddress" class="control-label">Sequence No. <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control input-icon required" name="sequence_no" placeholder="Sequence No." id="sequence_no" value="" />
                            @if ($errors->has('sequence_no'))
                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                            @endif
                        </div> -->

                        {{-- <div class="form-group message_sequence_div" id="message_sequence_div">
                            <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                            <select class="form-control form-control-sm required selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                                <option value="">Select</option>
                                @if($message_count > 0)
                                @for ($i = 0; $i < $message_count; $i++)
                                <option value="{{$i + 1 }}" @if(old('sequence_no', empty($record))) " "; @else @if($sequence_no == ($i + 1)) selected="selected"; @endif @endif>{{$i + 1 }}</option>
                                @endfor
                                @endif
                            </select>
                            @if ($errors->has('sequence_no'))
                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                            @endif  
                        </div> --}}



                        <div class="form-group">
                            <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                            <!-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                                <option value="">Select</option>
                                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '
                                    1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                            </select> -->
                            <div class="form-group">
                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                    <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            @if ($errors->has('e_status'))
                            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                            @endif 
                        </div>
                        <button type="submit" class="btn btn-primary mt-3" id="cms_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                        <button type="button" class="btn btn-outline-danger mt-3 reset_message_form">Cancel</button>
                    </div>
                </form>     
    </div>
</div>
<script>
    $(document).ready(function () {
        $('.spinner-add-edit-form').hide();
        
        // $('#news_description_edit').ckeditor(
        //     extraAllowedContent: 'span;ul;li;table;td;style;*[id];*(*);*{*}',
        // height: '500px',
        // );
        // CKEDITOR.instances.news_description_edit.on('blur', function() { CKEDITOR.instances.news_description_edit.updateElement();});
    //     $('#news_description_edit').ckeditor({
    //     extraAllowedContent: 'span;ul;li;table;td;style;*[id];*(*);*{*}',
    //     height: '500px',
    // });
    // CKEDITOR.instances.news_description_edit.on('change', function () {
    //     CKEDITOR.instances.news_description_edit.updateElement();
    // });

    // CKEDITOR.instances.news_description_edit.on('blur', function () {
    //     CKEDITOR.instances.news_description_edit.updateElement();
    // });

    // $("#news_submit").click(function () {
    //     CKEDITOR.instances.news_description_edit.updateElement();
    // });
        $('.feedback_type').click(function () {
            // console.log($(this).val());
            if ($(this).val() == 'muticheck' || $(this).val() == 'mcq') {
                $("#feedback-values-div-edit").removeClass('hide');
                $(".feedback_values").each(function () {
                    $(this).addClass('required');
                });
            } else {
                $(".feedback_values").each(function () {
                    $(this).removeClass('required');
                });
                $("#feedback-values-div-edit").addClass('hide');
            }
        });

        $('.is_for_all').click(function () {
            console.log($(this).val());
            if ($(this).val() == 1) {
                $(".customer_list").addClass('hide');
                $("#customers").removeClass('required');
                
            } else {
                $(".customer_list").removeClass('hide');
                $("#customers").addClass('required');
            }
        });

    });
    $("#frmEdit").submit(function () {
        var form = $("#frmEdit");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');

        $(document).on("click","#frmEdit",function(){
            CKEDITOR.instances.news_description_edit.updateElement();
        });

        if (form_valid("#frmEdit")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEdit')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEdit").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                beforeSend: function(){
                  $('.spinner-add-edit-form').show();
                },
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        $(document).find('.required').removeAttr('style');
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            //window.location.href = $("#redirect_url").val();
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            toastr.success('Feedback edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            toastr.success('Feedback edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                        $('#news_description').css('display','none');
                    } else {
                        form.find('.duplicate_name_error').show();
                        $("#btn_usp_intro").text("Save");
                        $("#btn_usp_intro").append("<i class='fa fa-check-square-o'></i>");
                        $(data).each(function (i, val) {

                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
</script>