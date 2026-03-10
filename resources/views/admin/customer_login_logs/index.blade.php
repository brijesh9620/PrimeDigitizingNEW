@extends(ADMIN_LAYOUT)
@section('content')
<style>
	.error-inner{color:red;}
</style>
<div class="layout-px-spacing table-order-pagi-full">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Users - Login Logs - {{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>{{ $title }} List</h4>
                <div class="alert alert-success display-hide" id="status_success">
                    <span class="close" data-close="alert"></span>
                    {{STATUS_SUCCESS}}
                </div>
                <div class="alert alert-danger display-hide" id="status_error">
                    <span class="close" data-close="alert"></span>
                    {{STATUS_ERROR}}
                </div>
                @if(Session::has('success-message'))
                <div class="Metronic-alerts alert alert-success fade in show">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-check "></i>
                    <span class="message">{!!Session::get('success-message')!!}</span>
                </div>
                @endif
                @if(Session::has('error-message'))
                <div class="Metronic-alerts alert alert-danger fade in show">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-close "></i>
                    <span class="message">{!!Session::get('error-message')!!}</span>
                </div>
                @endif

                <div class="table-responsive mb-4">
                    <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                        <thead>
							<tr role="row" class="heading">
                                <th class="actions no-sort">
                                    #
                                </th>
                                <th>
                                    Customer ID
                                </th>
								<th>
									Customer Name
								</th>
								<th>
									Time
								</th>
								<th class="no-sort">
									IP Address
								</th>
                                <th>
                                    City
                                </th>
								<th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
									Actions
								</th>
							</tr>
							<tr role="row" class="filter hide">
                                <td rowspan="1" colspan="2">
                                    <input type="text" name="v_cust_id" class="form-control form-filter input-sm"/>
                                </td>
								<td rowspan="1" colspan="1">
                                    <input type="text" name="v_customer_name" class="form-control form-filter input-sm"/>
								</td>
								<td rowspan="1" colspan="1">

								</td>
								<td rowspan="1" colspan="1">
                                    <input type="text" name="v_ip_address" class="form-control form-filter input-sm" />
                                </td>
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="v_city" class="form-control form-filter input-sm" />
                                </td>
								<td rowspan="1" class="actions" colspan="1">
									<div class="mt-2">
										<button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                        <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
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
    </div>
</div>
<script>
    $(document).ready(function(){
        var url = ADMIN_URL+'customer-login-logs/list-ajax';
        TableAjax.init(url,[0, "desc"]);
	});
</script>
@stop
