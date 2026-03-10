@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
</style>


<div class="layout-px-spacing table-order-pagi-half">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }}</li>
    </ol>
</nav>
@if(auth()->guard('admin')->user()->e_user_type == 'Admin')
<a class="btn btn-primary" href="{{ ADMIN_URL }}feedback/add" > Add feedback</a>
@endif
<!-- <div class="toggle-switch">
    <a class="btn btn-outline-primary" href="javascript:void(0);" id="add_form_show">
        <i class="fa fa-plus"></i>
        <span class="">Add a new Message</span>
    </a>
</div> -->
</div>
<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h4>{{ $title }} List</h4>
            {{-- <div class="alert alert-success display-hide" id="status_success">
                <span class="close" data-close="alert"></span>
                {{STATUS_SUCCESS}}
        </div>
        <div class="alert alert-danger display-hide" id="status_error">
            <span class="close" data-close="alert"></span>
            {{STATUS_ERROR}}
        </div> --}}
        <div class="alert alert-danger display-hide" id="default_status_error">
            <span class="close" data-close="alert"></span>
            You have already 2 active default message.
        </div>
        @if(Session::has('success-message'))
        {{-- <div class="Metronic-alerts alert alert-success fade in show">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-check "></i>
                <span class="message">{!!Session::get('success-message')!!}</span>
            </div> --}}
        <script type="text/javascript">
            toastr.success('<?php echo Session::get('success-message') ?>', 'Success!');
        </script>
        @endif
        @if(Session::has('error-message'))
        {{-- <div class="Metronic-alerts alert alert-danger fade in show">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-close "></i>
                <span class="message">{!!Session::get('error-message')!!}</span>
            </div> --}}
        <script type="text/javascript">
            toastr.error('<?php echo Session::get('error-message') ?>', 'Error!');
        </script>
        @endif
        <div class="table-responsive mb-4">
            <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                <thead>                
                    <tr role="row" class="heading">
                        <th>
                            #
                        </th>
                        <th>
                            Type
                        </th>
                        <th width="300">
                            Question
                        </th> 
                        <th width="300">
                            Values
                        </th> 
                        <th width="200">
                            Customers
                        </th>
                        <th width="80">
                            Start Date
                        </th>
                        <th width="80">
                            Expiry Date
                        </th>
                        <th>
                            Status
                        </th>                                   
                        <th class="actions no-sort" style="width: 190px;">
                            Actions
                        </th>
                    </tr>
                    <tr role="row" class="filter hide">
                        <td rowspan="1" colspan="2">
                            <div class="filter-selectpicker">
                                <select class="form-filter selectpicker" id="type" name="type">
                                    <option value="">Select</option>
                                    <option value="0" >Landing</option>
                                    <option value="1" >Dashboard</option>
                                    <option value="2" >Landing + Dashboard</option>
                                </select>
                            </div>
                        </td>
                        <td rowspan="1" colspan="1">
                            <input type="text" name="question" class="form-control form-filter input-sm"/>
                        </td> 
                        <td rowspan="1" colspan="1">
                            <input type="text" name="mcq_values" class="form-control form-filter input-sm"/>
                        </td> 
                        <td rowspan="1" colspan="1">
                            <div class="filter-selectpicker">
                                <select class="form-filter selectpicker" id="customer_id" name="customer_id" data-live-search="true">
                                    <option value="">Select</option>
                                    @if(isset($customers)&&!empty($customers))
                                    @foreach($customers as $val)
                                    <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </td>

                        <td rowspan="1" colspan="1">
                            <input type="text" name="d_starts_date" id="d_starts_date" class="form-control form-filter input-sm date_picker_new d_starts_date" autocomplete="off"/>
                        </td>

                        <td rowspan="1" colspan="1">
                            <input type="text" name="d_expiry_date" id="d_expiry_date" class="form-control form-filter input-sm date_picker_new d_expiry_date" autocomplete="off"/>
                        </td>

                        <td rowspan="1" colspan="1">
                            <div class="filter-selectpicker">
                                <select class="form-filter selectpicker" id="e_status" name="e_status">
                                    <option value="">Select</option>
                                    <option value="1">{{ ACTIVE_STATUS }}</option>
                                    <option value="0">{{ INACTIVE_STATUS }}</option>
                                </select>
                            </div>
                        </td>

                        <td rowspan="1" class="actions" colspan="1">
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                <button class="btn btn-sm btn-outline-primary filter-cancel mt-1"><i class="fa fa-times"></i> Reset</button>
                            </div>
                        </td>
                    </tr>                                
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="for" value="Feedback">
{{-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 layout-spacing promocode_section hide">
        <div class="widget-content widget-content-area br-6">
            <h4>Manage {{$title}}</h4>
<div class="add-form" id="add-form">
    <div class="table-responsive mb-4">
        <div class="widget-content underline-content">
            <form  action="{{ ADMIN_URL.'feedback/add' }}" class="form-horizontal" id="frmAdd_new" method="POST" enctype="multipart/form-data">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                        <label for="inputAddress" class="control-label">Feedback Type</label>
                        <div class="n-chk">
                            <label class="new-control new-radio radio-primary main-group">
                                <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" checked="checked" value="star-rating" data-fouc="">
                                <span class="new-control-indicator"></span>Rating - Star
                            </label>
                        </div> 
                        <div class="n-chk">
                            <label class="new-control new-radio radio-primary main-group">
                                <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="muticheck" data-fouc="">
                                <span class="new-control-indicator"></span>Multi Check
                            </label>
                        </div> 
                        <div class="n-chk">
                            <label class="new-control new-radio radio-primary main-group">
                                <input type="radio" class="new-control-input switch required-one feedback_type" name="feedback_type" value="mcq" data-fouc="">
                                <span class="new-control-indicator"></span>Multiple Choice Questions
                            </label>
                        </div>

                        @if ($errors->has('feedback_type'))
                        <span class="help-block help-block-error" >{{ $errors->first('feedback_type') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="control-label ">Question <span class="text-danger"> *</span></label>
                        <textarea class="form-control  input-icon text_area required" name="question" placeholder="Question" id="question"></textarea>
                        @if ($errors->has('question'))
                        <span class="help-block help-block-error" >{{ $errors->first('question') }}</span>
                        @endif
                    </div>

                    <div class="form-group hide" id="feedback-values-div">
                        <label for="inputAddress" class="control-label ">Values <span class="text-danger"> *</span></label>
                        <div class="row">
                            <div class="col-6">
                                <input type="text" class="form-control input-icon feedback_values mb-1" name="feedback_values[]" placeholder="Option 1" id="option_1"/>
                                <input type="text" class="form-control input-icon feedback_values" name="feedback_values[]" placeholder="Option 2" id="option_2"/>
                            </div>
                            <div class="col-6">
                                <input type="text" class="form-control input-icon mb-1 feedback_values" name="feedback_values[]" placeholder="Option 3" id="option_3"/>
                                <input type="text" class="form-control input-icon feedback_values" name="feedback_values[]" placeholder="Option 4" id="option_4"/>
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
                                                    <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" checked="checked">
                                                    <span class="new-control-indicator"></span>All Customers
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="n-chk">
                                                <label class="new-control new-checkbox checkbox-primary">
                                                    <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type">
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
                        <div class="form-group customer_list hide">
                            <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                            <div class="customers-boxs">
                                <select class="selectpicker form-control" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                    @if(isset($customers)&&!empty($customers))
                                    @foreach($customers as $val)
                                    <option value="{{$val->enc_id}}"></option>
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
                        <input type="text" class="form-control input-icon required d_filter_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date" autocomplete="off"/>
                        @if ($errors->has('start_date'))
                        <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="control-label">Expiry Date <span class="text-danger"> *</span></label>
                        <input type="text" class="form-control input-icon required d_filter_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" autocomplete="off"/>
                        @if ($errors->has('end_date'))
                        <span class="help-block help-block-error" >{{ $errors->first('end_date') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                        <div class="form-group">
                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" checked="checked">
                                <span class="slider"></span>
                            </label>
                        </div>
                        @if ($errors->has('e_status'))
                        <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                        @endif 
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" id="news_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                    <button type="button" class="btn btn-outline-danger mt-3 reset_message_form">Cancel</button>
                </div>
            </form>     
        </div>
    </div>
</div>
<div class="edit-form" id="edit-form">
</div>
</div>
</div> --}}

</div>
</div>
<div class="modal fade" id="message-expiry-change" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><span class="header_name">Change Message Expiry</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
                <div class="row">
                    <div class="col-md-12">
                        <input type="hidden" class="form-control form-control-sm" name="message_id" id="message_id" value=""/>
                        <div class="form-group">
                            <label for="country">Expiry Date </label>
                            <input type="text" class="form-control form-control-sm input-icon d_expiry_date_message_change" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date_message_change" value=""/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
                <button type="submit" class="btn btn-primary" id="change_message_expiry_date">Change</button>

            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Customers <span class="btn btn-outline-dark p-0 total_customer_count"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
            </div>
        </div>
    </div>
</div>  
<script>
    $(document).ready(function () {
        //$('#customer_id').select2();

        var url = ADMIN_URL + 'feedback/list-ajax';
        TableAjax.init(url);
    });


    $(document).on("click", ".read-more-show", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        $(".total_customer_count").text($(this).attr('data-total'));
        $.ajax({
            type: "get",
            url: "feedback/get-customers",
            data: {id: id},
            success: function (response) {
                if (response == 'FALSE') {

                } else {
                    $('#message-body').html(response);
                    $('#messagebox').modal('show');
                }
            }
        });
    });

    $(document).on('change', '#change_status_message', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var btn = $(this);
        var id = $(this).attr('data-id');
        var token = '<?php echo csrf_token() ?>';
        var disabled = $(this).attr('data-disabled');
        if (status == 1 && disabled == 'disabled') {
            $(document).find('#message_id').val(id);
            $(".d_expiry_date_message_change").datepicker({
                format: 'mm/dd/yyyy',
                autoclose: true,
                todayHighlight: true,
            });
            $(document).find('#message-expiry-change').modal('show');
        } else {
            var url = '{{ ADMIN_URL }}feedback/edit-status/' + id;
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, e_status: status},
                success: function (data) {
                    if ($.trim(data.message) == "TRUE") {
                        $('#status_success').show();
                        $('#status_error').hide();
                        if (data.default_count >= 2) {
                            $(".default_form_text").removeClass('hide');
                            $(".default_form").addClass('hide');
                        } else {
                            $(".default_form_text").addClass('hide');
                            $(".default_form").removeClass('hide');
                        }
                        setTimeout(function () {
                            $("#status_success").fadeOut(2000);
                        }, 4000);
                    } else if ($.trim(data.message) == "DEFAULT_FALSE") {
                        toastr.error('Expired!! Change date to turn on.', 'error!');
                        $(btn).prop('checked', false);
                        $(btn).parent().removeClass('checked');
                        $(btn).removeAttr('checked');
                    } else {
                        $(btn).prop('checked', false);
                        $(btn).parent().removeClass('checked');
                        $(btn).removeAttr('checked');
                        $('#status_success').hide();
                        $('#status_error').show();
                        setTimeout(function () {
                            $("#status_error").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        }
    });
    
    $(document).on('click', '#change_message_expiry_date', function (e) {
        e.preventDefault();
        var id=$(document).find('#message_id').val();
        if(id !== undefined && id!=''){
            var date=$(document).find('#d_expiry_date_message_change').val();
            var token = '<?php echo csrf_token() ?>';
            var url = '{{ ADMIN_URL }}feedback/change-expiry-date/' + id;
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, e_status: 1,date:date},
                success: function (data) {
                    if ($.trim(data) == "TRUE") {
                        $(document).find('#message_id').val('');
                         toastr.success('Exipry date changes and Message activated', 'Success!');
                        $(document).find('#message-expiry-change').modal('hide');
                    } else {
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        }else{
            toastr.error('Please try again later.', 'error!');
        }
    })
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
        }).datepicker("setDate", new Date());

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
        }).datepicker("setDate", new Date());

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

        $(document).on('click', '.archive_feedback', function () {
            var url = $(this).attr('data-url');
            if (typeof url !== 'undefined') {
                var el = $(this);
                bootbox.confirm({
                    message: "Are you sure want to archive this feedback?",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'btn-outline-primary'
                        },
                        cancel: {
                            label: 'No',
                            className: 'btn-outline-danger'
                        }
                    },
                    callback: function (confirmed) {
                        if (confirmed) {
                            $.ajax({
                                type: 'POST',
                                url: url,
                                success: function (data) {
                                    if ($.trim(data) == "TRUE") {
                                        toastr.success('Feedback archived.', 'Success!');
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                }
                            });
                        }
                    }
                });
            } else {
                toastr.error('Something went wrong. Try again.', 'Error!');
            }
        });

    });
</script>
@stop