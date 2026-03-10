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
                            <label class="control-label"><strong>Design Type </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static design-type"></p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Price </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static price"></p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Discount Price </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static d-price"></p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Dimensions </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static dimensions"></p>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Stitch Count </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static stitch-count"></p>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Design Category </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static design-category"></p>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>File Type </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static file-type"></p>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-3">
                            <label class="control-label"><strong>Design </strong></label>
                        </div>
                        <div class="col-9">
                            <p class="form-control-static design-image"></p>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-3">
                            <label class="control-label"><strong>Digitized File </strong></label>
                        </div>
                        <div class="col-9">
                            <p class="form-control-static digitized-file"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a class="btn btn-primary edit_design" href="javascript:void(0)"><i class="fa fa-edit"></i> Edit</a>
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
            </div>
        </div>
    </div>
</div>  
<script>
    $(document).on("click", ".design-show", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        $.ajax({
            type: "get",
            url: ADMIN_URL + "design/get",
            data: {id: id},
            success: function (response) {
                if (response == 'FALSE') {
                    toastr.error('Please try again later.', 'error!');
                } else {
                    var design = JSON.parse(response);

                    $('.edit_design').attr('href', ADMIN_URL + 'design?k=' + id);
                    $('.header_name').text(design.design_sku + ' - ' + design.design_name);
                    $('.design-type').text(design.design_type);
                    var design_price = design.is_free == '1' ? 'Free' : '$' + design.price;
                    $('.price').text(design_price);
                    var discount_price = (design.discount_price !== null) ? '$' + design.discount_price : '-';
                    $('.d-price').text(discount_price);
                    var d_dimensions_type = "";
                    var d_dimensions_width = "";
                    if (design.dimensions_height !== null) {
                        d_dimensions_type = "Height";
                        d_dimensions_width = design.dimensions_height;
                    } else {
                        d_dimensions_type = "Width";
                        d_dimensions_width = design.dimensions_width;
                    }
                    $('.dimensions').text(d_dimensions_width + ' ' + design.dimensions_type + '|' + d_dimensions_type);
                    var stitch_count = (design.stitch_count !== null) ? '$' + design.stitch_count : '-';
                    $('.stitch-count').text(stitch_count);
                    var design_category = (design.design_category_text !== null) ? design.design_category_text : '-';
                    $('.design-category').text(design_category);
                    var file_type = (design.file_type_text !== null) ? design.file_type_text : '-';
                    $('.file-type').text(file_type);
                    $('.design-image').html(design.design);
                    $('.digitized-file').html(design.digitized_file);
                    $('#designbox').modal('show');
                }
            }
        });
    });
</script>