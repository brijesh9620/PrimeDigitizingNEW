<div class="modal fade" id="designbox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><span class="header_name"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Details for hold </strong></label>
                        </div>
                        <div class="col-8">
                            <textarea name="details_for_hold" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a class="btn btn-primary put_on_hold" href="javascript:void(0)"><i class="fa fa-edit"></i> Put On Hold</a>
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
            </div>
        </div>
    </div>
</div>  
<script>
    $(document).on("click", ".on_hold_btn", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        console.log(id);
        return false;
        $.ajax({
            type: "get",
            url: ADMIN_URL + "design/get",
            data: {id: id},
            success: function (response) {
                if (response == 'FALSE') {
                    toastr.error('Please try again later.', 'error!');
                } else {
                    $('#designbox').modal('show');
                }
            }
        });
    });
</script>