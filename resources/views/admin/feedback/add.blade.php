@extends(ADMIN_LAYOUT)
@section('content')
<div class="layout-px-spacing">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}payments">Payments</a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{$title}}</li>
            </ol>
        </nav>
    </div>

    <div class="row layout-top-spacing" id="place-order-page">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
            <div class="bio layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row">
                        <div class="col-lg-4 offset-lg-4">
                            <div class="card1">
                                <h3 class="order_title">{{$title}}</h3>
                                 @if(!isset($record))
                                 <?php
                                 $queryString = '';
                                 $type = isset($_GET['type']) ? $_GET['type'] : '';
                                 if ($type != '') {
                                     $queryString = '?type=' . $type;
                                 }
                                 ?>
                                <form  action="{{ ADMIN_URL.'feedback/add' }}" class="form-horizontal" id="frmAdd" method="POST" enctype="multipart/form-data">
                                <input type="hidden" value="{{ action('Admin\FeedbackController@getIndex') }}" name="redirect_url" id="redirect_url">
                                @else
                                <form  action="{{action('Admin\FeedbackController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEditFeedback" method="POST">
                                    <input type="hidden" value="{{ action('Admin\FeedbackController@getIndex') }}" name="redirect_url" id="redirect_url">
                                @endif
                                
                                    <input type="hidden" name="for" value="Feedback">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Feedback Type</label>
                                            <div class="n-chk">
                                                <label class="new-control new-radio radio-primary main-group">
                                                    <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="star-rating" data-fouc="" {{!isset($record) ? 'checked="checked"' : (isset($record->feedback_type) && $record->feedback_type == 'star-rating' ? 'checked="checked"' : '')}}>
                                                    <span class="new-control-indicator"></span>Ratings
                                                </label>
                                            </div> 
                                            <div class="n-chk">
                                                <label class="new-control new-radio radio-primary main-group">
                                                    <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="muticheck" data-fouc="" {{isset($record->feedback_type) && $record->feedback_type == 'muticheck' ? 'checked="checked"' : ''}}>
                                                    <span class="new-control-indicator"></span>Multi choice
                                                </label>
                                            </div> 
                                            <div class="n-chk">
                                                <label class="new-control new-radio radio-primary main-group">
                                                    <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="mcq" data-fouc="" {{isset($record->feedback_type) && $record->feedback_type == 'mcq' ? 'checked="checked"' : ''}}>
                                                    <span class="new-control-indicator"></span>Single choice
                                                </label>
                                            </div>
        
                                            @if ($errors->has('feedback_type'))
                                            <span class="help-block help-block-error" >{{ $errors->first('feedback_type') }}</span>
                                            @endif
                                        </div>
        
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label ">Question <span class="text-danger"> *</span></label>
                                            <textarea class="form-control  input-icon text_area required" name="question" placeholder="Question" id="question">{{ isset($record->question) ? $record->question : ''}}</textarea>
                                            @if ($errors->has('question'))
                                            <span class="help-block help-block-error" >{{ $errors->first('question') }}</span>
                                            @endif
                                        </div>
        
                                        <div class="form-group {{!isset($record) ? 'hide' : (isset($record->feedback_type) && $record->feedback_type == 'star-rating' ? 'hide' : '')}}" id="feedback-values-div">
                                            <label for="inputAddress" class="control-label ">Values <span class="text-danger"> *</span></label>
                                            <?php $mcq_values = isset($record->mcq_values) ? json_decode( $record->mcq_values ) : '' ?>
                                            <div class="row">
                                                <div class="col-6">
                                                    <input type="text" class="form-control input-icon feedback_values mb-1" name="feedback_values[]" placeholder="Option 1" id="option_1" value="{{isset($mcq_values[0]) ? $mcq_values[0] : ''}}" />
                                                    <input type="text" class="form-control input-icon feedback_values" name="feedback_values[]" placeholder="Option 2" id="option_2" value="{{isset($mcq_values[1]) ? $mcq_values[1] : ''}}" />
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control input-icon mb-1 feedback_values" name="feedback_values[]" placeholder="Option 3" id="option_3" value="{{isset($mcq_values[2]) ? $mcq_values[2] : ''}}" />
                                                    <input type="text" class="form-control input-icon feedback_values" name="feedback_values[]" placeholder="Option 4" id="option_4" value="{{isset($mcq_values[2]) ? $mcq_values[2] : ''}}" />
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
                                                            <div class="col-6">
                                                                <div class="n-chk">
                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" {{!isset($record) ? 'checked="checked"' : (isset($record->is_for_all) && $record->is_for_all == '1' ? 'checked="checked"' : '')}}>
                                                                        <span class="new-control-indicator"></span>All Customers
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="n-chk">
                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                        <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '0' ? 'checked="checked"' : ''}}>
                                                                        <span class="new-control-indicator"></span>Individual Customer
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
                                            @if(isset($customer_ids))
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
                                            @else
                                            <div class="form-group customer_list hide">
                                                <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                                <div class="customers-boxs">
                                                    <select class="selectpicker form-control" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                                        @if(isset($customers)&&!empty($customers))
                                                        @foreach($customers as $val)
                                                        <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                    <!-- <button type="button" class="btn btn-primary multiselect-toggle-selection-button">Select All</button> -->
                                                    @if ($errors->has('customers'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Start Date <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required d_filter_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date"  value="{{  isset($record->start_date) && strtotime($record->start_date) > 0 ? date('m/d/Y', strtotime($record->start_date)) : ''}}" autocomplete="off"/>
                                            @if ($errors->has('start_date'))
                                            <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                                            @endif
                                        </div>
        
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Expiry Date <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required d_filter_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ isset($record->end_date) && strtotime($record->end_date) > 0 ? date('m/d/Y', strtotime($record->end_date)) : ''}}" autocomplete="off"/>
                                            @if ($errors->has('end_date'))
                                            <span class="help-block help-block-error" >{{ $errors->first('end_date') }}</span>
                                            @endif
                                        </div>
        
                                        <div class="form-group">
                                            <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                    <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) checked="checked"; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                                                    <span class="slider"></span>
                                                </label>
                                            </div>
                                            @if ($errors->has('e_status'))
                                            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                            @endif 
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3" id="news_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                       <a href="{{ ADMIN_URL }}feedback" class="btn btn-outline-danger mt-3 ">Cancel </a>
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

<script>
    $(document).ready(function () {

        $("#payment_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
            endDate:new Date(),
        }).datepicker("setDate", new Date());

        $('#customer_id').select2({
            placeholder: 'Select a Customer',
            ajax: {
                url: ADMIN_URL + 'payments/find-customer',
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    //console.log(data);
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        var customer = '<?php echo (isset($_GET['customer'])) ? $_GET['customer'] : '' ?>';
        if (customer != '') {
            $.ajax({
                enctype: 'multipart/form-data',
                url: ADMIN_URL + 'payments/get-customer/' + customer,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    if (data) {
                        data = JSON.parse(data);
                        $('#customer_id').select2('destroy').empty().select2({data: [data]});
                        setTimeout(function () {
                            $("#customer_id").trigger('change');
                        }, 1000);
                    } else {
                        toastr.error('Please try again later.', 'Error!');
                    }
                },
                error: function (e) {
                    toastr.error('Please try again later.', 'Error!');
                }
            });
        }

        $(document).on('change', '#customer_id', function() {
            var customer_id = $(this).val();
            $.ajax({
                type:'GET',
                url:ADMIN_URL+'payments/customer-order/'+customer_id,
                success:function(data) {
                    if(data == 'NO_ORDERS') {
                        toastr.error('No orders found.', 'Error!');
                    } else if(data == 'FALSE') {
                        toastr.error('Please try again later.', 'Error!');
                    } else {
                        
                        if(data.monthly_allow == '1') {
                            $("#order_id").html(data.html);
                            var select_items = JSON.parse(data.select_value);
                            $('#order_id').selectpicker('val', select_items);
                            $('#order_id').selectpicker('refresh');
                            $('.single_order').addClass('hide');
                            $('.monthly_order').removeClass('hide');
                            $('#single_order_id').removeClass('required');
                            $('#order_id').addClass('required');
                        } else {
                            $("#single_order_id").html(data.html);
                            $('#single_order_id').selectpicker('val', data.html);
                            $('#single_order_id').selectpicker('refresh');
                            $('.single_order').removeClass('hide');
                            $('.monthly_order').addClass('hide');
                            $('#single_order_id').addClass('required');
                            $('#order_id').removeClass('required');
                        }
                    }
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function () {

        $(".d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_expiry_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_expiry_date').datepicker('setStartDate', null);
        }).datepicker();

        $(".d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_starts_date').datepicker('setEndDate', endDate);
            $('.d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_starts_date').datepicker('setEndDate', null);
        }).datepicker();

        $(".d_filter_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_filter_expiry_date').datepicker('setStartDate', startDate);
            $('.d_filter_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_filter_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate",'{{isset($record->start_date) ? isset($record->start_date) && strtotime($record->start_date) > 0 ? date("m/d/Y", strtotime($record->start_date)) : '' : ' + new Date() + '}}');

        $(".d_filter_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_filter_starts_date').datepicker('setEndDate', endDate);
            $('.d_filter_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_filter_starts_date').datepicker('setEndDate', null);
        }).datepicker("setDate", '{{isset($record->end_date) ? isset($record->end_date) && strtotime($record->end_date) > 0 ? date("m/d/Y", strtotime($record->end_date)) : '' : ' + new Date()+ '}}');

        $('.feedback_type').click(function () {
            if ($(this).val() == 'muticheck' || $(this).val() == 'mcq') {
                $("#feedback-values-div").removeClass('hide');
                $(".feedback_values").each(function () {
                    $(this).addClass('required');
                });
            } else {
                $(".feedback_values").each(function () {
                    $(this).removeClass('required');
                });
                $("#feedback-values-div").addClass('hide');
            }
        });

        $('.is_for_all').click(function () {
            if ($(this).val() == 1) {
                $(".customer_list").addClass('hide');
                $("#customers").removeClass('required');

            } else {
                $(".customer_list").removeClass('hide');
                $("#customers").addClass('required');
            }
        });

    });

    $("#frmEditFeedback").submit(function () {
        $('.spinner-add-edit-form').show();
        var form = $("#frmEditFeedback");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEditFeedback")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEditFeedback')[0]);
            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    formData.append("v_application_images[]", attachmentFiles[i].file);
                }
                //attachmentFiles = [];
            }
            if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                for (var i = 0, len = activeFiles.length; i < len; i++) {
                    formData.append("v_activeFiles[]", activeFiles[i].file);
                }
                //activeFiles = [];
            }
            if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                if ($('.design_jq_change').length > 0) {
                    $('.design_jq_change').each(function (i, obj) {
                        var status = '';
                        if ($(obj).is(":checked")) {
                            attachmentFilesStatus[i].status = '1';
                        } else {
                            attachmentFilesStatus[i].status = '0';
                        }
                    });
                }
                for (var i = 0, len = attachmentFilesStatus.length; i < len; i++) {
                    formData.append("digitizing_status[]", attachmentFilesStatus[i].status);
                }


                //activeFiles = [];
            }

            if ($('.change_digitizing_edit_status').length > 0) {
                $('.change_digitizing_edit_status').each(function (i, obj) {
                    var status = '';
                    if ($(obj).is(":checked")) {
                        status = '1';
                    } else {
                        status = '0';
                    }

                    formData.append("digitizing_status_edit[]", status);
                });
            }

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEditFeedback").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            $("html, body").animate({
                                scrollTop: 0
                            }, 600);
                            $('.spinner-add-edit-form').hide();
                            // toastr.success($('input[name=for]').val() + ' edited.', 'Success!');
                            setTimeout(function () {
                                window.location.href = $("#redirect_url").val();
                            }, 3000);
                            //window.location.href = $("#redirect_url").val();
                            /*$('#frmAdd_new').trigger("reset");
                             $('#edit-form').hide();
                             $('#add-form').show();
                             toastr.success('User edited successfully.', 'Success!');
                             $('#datatable_ajax').DataTable().ajax.reload();*/
                        } else {
                            //window.location = strstr($("#frmEditFeedback").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('#add-form').show();
                            // toastr.success('User updated.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#frmEditFeedback #' + key).closest('.form-group').addClass('has-error');
                                $('#frmEditFeedback #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#frmEditFeedback #' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            $('.spinner-add-edit-form').hide();
            save_and_continue_flag = false;
        }
        return false;
    });
</script>
@stop