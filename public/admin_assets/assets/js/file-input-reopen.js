$(document).ready(function () {
	// Modal template
   var modalTemplate = '<div class="modal-dialog modal-lg" role="document">\n' +
            '  <div class="modal-content">\n' +
            '    <div class="modal-header align-items-center">\n' +
            '      <h6 class="modal-title">{heading} <small><span class="kv-zoom-title"></span></small></h6>\n' +
            '      <div class="kv-zoom-actions btn-group">{toggleheader}{fullscreen}{borderless}{close}</div>\n' +
            '    </div>\n' +
            '    <div class="modal-body">\n' +
            '      <div class="floating-buttons btn-group"></div>\n' +
            '      <div class="kv-zoom-body file-zoom-content"></div>\n' + '{prev} {next}\n' +
            '    </div>\n' +
            '  </div>\n' +
            '</div>\n';
    // Buttons inside zoom modal
    var previewZoomButtonClasses = {
        toggleheader: 'btn btn-light btn-icon btn-header-toggle btn-sm',
        fullscreen: 'btn btn-light btn-icon btn-sm',
        borderless: 'btn btn-light btn-icon btn-sm',
        close: 'btn btn-light btn-icon btn-sm'
    };
    // Icons inside zoom modal classes
    var previewZoomButtonIcons = {
        prev: '<i class="icon-arrow-left32"></i>',
        next: '<i class="icon-arrow-right32"></i>',
        toggleheader: '<i class="icon-menu-open"></i>',
        fullscreen: '<i class="icon-screen-full"></i>',
        borderless: '<i class="icon-alignment-unalign"></i>',
        close: '<i class="icon-cross2 font-size-base"></i>'
    };
    var fileActionSettings = {
        removeIcon: '<i class="icon-bin"></i>',
        uploadClass: '',
        zoomIcon: '<i class="icon-zoomin3"></i>',
        zoomClass: '',
//        indicatorNew: '<i class="icon-file-plus text-success"></i>',
        indicatorSuccess: '<i class="icon-checkmark3 file-icon-large text-success"></i>',
        indicatorError: '<i class="icon-cross2 text-danger"></i>',
        indicatorLoading: '<i class="icon-spinner2 spinner text-muted"></i>',
    };

    var fileinput_option = '';
    var file_id = '#' + $(document).find('.file-input-reopen:last').attr('id');

    var allfiles = [];
    var removefiles = [];
    var previewFiles = [];
    var previewIdFiles = [];

    var total_allowed = 0;

    function set_fileinput_reopen() {
        file_id = '#' + $(document).find('.file-input-reopen:last').attr('id');
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        total_allowed = (5 - parseInt(file_count) - $(document).find('#file_count_reopen').val());
        total_allowed = (total_allowed < 0) ? 0 : total_allowed;

        $(document).find("#file_input_uploaded_files_count_reopen").val(total_allowed);
        fileinput_option = {
            browseLabel: 'Upload Design',
            browseIcon: '<i class="icon-file-plus mr-2"></i>',
            showUpload: false,
            showRemove: true,
            showCancel: false,
            removeLabel: 'Remove',
            removeClass: 'btn btn-danger',
            removeIcon: '<i class="icon-cross2 font-size-base mr-2"></i>',
            maxFileCount: total_allowed,
            maxFileSize: 5000,
            previewFileType: 'any',
            dropZoneEnabled: false,
            layoutTemplates: {
                icon: '<i class="icon-file-check"></i>',
                modal: modalTemplate
            },
            removeFromPreviewOnError: true,
            allowedFileExtensions: ["10o", "ai", "amt42", "art", "art42", "cnd", "csd", "dat", "doc", "docx", "dsb", "dst", "dsz", "emb", "eps", "esl", "ess", "exp", "gif", "hus", "jef", "jpeg", "jpg", "ksm", "mjd", "ngs", "ofm", "pcd", "pcq", "pcs", "pdf", "pec", "pes", "png", "sas", "sew", "svg"],
            disabledPreviewExtensions: ["10o", "amt42", "art", "art42", "cnd", "csd", "dat", "dsb", "dst", "dsz", "emb", "esl", "ess", "exp", "hus", "jef", "ksm", "mjd", "ngs", "ofm", "pcd", "pcq", "pcs", "pec", "pes", "sas", "sew"],
            msgInvalidFileExtension: "Invalid extension for file '<b>{name}</b>'",
            msgFilesTooMany: "Number of files selected for upload <b>({n})</b> exceeds maximum allowed limit of <b>5</b>. Please retry your upload!",
            initialCaption: "Selecte images and embroidery file only",
            previewZoomButtonClasses: previewZoomButtonClasses,
            previewZoomButtonIcons: previewZoomButtonIcons,
            fileActionSettings: fileActionSettings,
            uploadUrl: SITE_URL + "place-order", // server upload action
            uploadAsync: true,
        }

    }

    function fileloadedreopen(previewId, ufile) {
        var ucount = 0;
        allfiles.push(previewId);
        $("#file_input_uploaded_files_reopen").val(allfiles);
        var ht = $(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').children('.kv-file-content').first().html();
        $('.v_design_reopen_print_span').html(ht);
        $('.v_design_reopen_print_span').removeClass('hide');
        if($.inArray(ufile.name, previewFiles) !== -1){
            var pfiles = $(document).find(".file-preview-thumbnails .kv-preview-thumb");
            $.each(pfiles, function (key, v) {
                if (previewId == v.id) {
                    $(document).find(this).addClass('removed-files').fadeOut();
                }
            });
            removefiles.push(previewId);
            $("#file_input_removed_files_reopen").val(removefiles);
            $('.file-input-reopen-div').append('<span class="help-block help-block-error file-input-reopen_error">'+ufile.name+' is already upload.</span>');
        } else {
            previewFiles.push(ufile.name);
            previewIdFiles.push(previewId);
        }

        if(ucount == 0) {
            var key = $(document).find('.file-input-reopen:last').attr('data-key');
            $(document).find("#v_design_reopen_div_" + key + " .file-input .input-group").hide();
            var count = 0;
            count = parseInt(key) + 1;
            var html = '<div class="v_design_reopen_div" id="v_design_reopen_div_' + count + '">' +
                    '<input type="file" class="file-input-reopen required-file file_extension" id="v_design_reopen_' + count + '" name="v_design[]" multiple="multiple" data-key="' + count + '" data-fouc groupid="v_design_reopen" >' +
                    '</div>';
            $(".file-input-reopen-div #v_design_reopen_div_" + key).after(html);
            file_id = '#v_design_reopen_' + count;
            set_fileinput_plugin_reopen(file_id);
            var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
            var tw = (5 - parseInt(file_count) - $(document).find('#file_count_reopen').val());
            tw = (tw < 0) ? 0 : tw;
            if (tw > 0) {

            } else {
                $("#v_design_reopen_div_" + count).addClass('hide');
            }
        }

        ucount = parseInt(ucount) + 1;
    }

    function fileimagesloadedreopen(file_id) {
        $(document).find(".file-input-reopen_error").remove();
        /*var key = $(document).find('.file-input-reopen:last').attr('data-key');
        $(document).find("#v_design_reopen_div_" + key + " .file-input-reopen .input-group").hide();
        var count = 0;
        count = parseInt(key) + 1;
        var html = '<div class="v_design_reopen_div" id="v_design_reopen_div_' + count + '">' +
                    '<input type="file" class="file-input-reopen required-file file_extension" id="_' + count + '" name="v_design_reopen[]" multiple="multiple" data-key="' + count + '" data-fouc groupid="v_design_reopen" >' +
                    '</div>';
        $(".file-input-reopen-div #v_design_reopen_div_" + key).after(html);
        file_id = '#v_design_reopen_' + count;
        set_fileinput_plugin(file_id);
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        var tw = (5 - parseInt(file_count) - $(document).find('#file_count').val());
        tw = (tw < 0) ? 0 : tw;
        if(tw > 0) {
            
        } else {
            $("#v_design_reopen_div_" + count).addClass('hide');
        }*/
    }


    function filepreremovereopen(id) {
        removefiles.push(id);
        $("#file_input_removed_files_reopen").val(removefiles);
        var files = $(document).find(".file-preview-thumbnails .kv-preview-thumb");
        $.each(files, function (key, v) {
            if (id == v.id) {
                $(document).find(this).addClass('removed-files').fadeOut();
            }
        });
        
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        if (file_count < ALLOW_FILE_COUNT) {
            var key = $(document).find('.file-input-reopen:last').attr('data-key');
            file_id = '#' + $(document).find('.file-input-reopen:last').attr('id');
            var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
            total_allowed = (5 - parseInt(file_count) - $(document).find('#file_count_reopen').val());
            total_allowed = (total_allowed < 0) ? 0 : total_allowed;
            $(file_id).fileinput('destroy').fileinput(fileinput_option);
            set_fileinput_reopen();
            $(file_id).fileinput('refresh', fileinput_option);
            $("#v_design_reopen_div_" + key).removeClass('hide');
            //set_fileinput_plugin(file_id);    
            
        }

        var index = previewIdFiles.indexOf(id);
        previewIdFiles.splice(index, 1);
        previewFiles.splice(index, 1);
        
    }

    function set_fileinput_plugin_reopen(file_id) {       
        set_fileinput_reopen();
        //if (total_allowed > 0) {
            $(document).find(file_id).fileinput(fileinput_option).on('filepreremove', function (event, id, index) {
                filepreremovereopen(id);               
                return false;
            }).on('fileloaded', function (event, file, previewId, fileId, index, reader) {
                fileloadedreopen(previewId, file);
            }).on('fileimagesloaded', function (event, previewId) {
                fileimagesloadedreopen(file_id);
            });
        //}
    }

    set_fileinput_plugin_reopen(file_id);

    $(document).on('click', '.file-drop-zone', function (e) {
        e.preventDefault();
        $(".file-input-reopen").trigger('click');
    });
    //kv-file-remove
    $(document).on('click', '.kv-file-remove', function (e) {
        e.stopPropagation();
        return false;
    });
});