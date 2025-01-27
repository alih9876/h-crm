<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <?php echo form_hidden('sale_review_meeting_id', $sale_meeting->id) ?>
    <div class="content">
                    <div class="row">
                        <div class="col-md-12 project-heading">
                       
                            <div class="tw-flex tw-flex-wrap tw-items-center">
                                <h3 class="project-name"><?php echo e('Sale Review Meeting No.').e($sale_meeting->id); ?></h3>
                             
                                <div class="visible-xs">
                                    <div class="clearfix"></div>
                                </div>

                                <div class="tw-items-center ltr:tw-space-x-2 tw-inline-flex">
                                 
                                    <a href="#" data-target="#add-edit-members" data-toggle="modal"
                                        class="tw-mt-1.5 rtl:tw-mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="tw-w-5 tw-h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </a>
                                </div>
                             
                            </div>

                          
                        </div>
                    </div>


                <div class="row">
                        <div class="col-md-12">
                            <div  class="_buttons">
                                    <?php if (staff_can('view',  'sale_review_meetings') && $prev_sale_meeting_id) { ?>
                                    <a href="<?php echo admin_url(); ?>SaleReviewMeetings/view/<?php echo e($prev_sale_meeting_id); ?>"
                                        class="btn btn-primary mright5 test pull-left display-block">
                                        <i class=" fa fa-arrow-left tw-mr-1"></i>
                                        <?php echo _l('Previous'); ?></a>
                                    <?php } ?>

                                    <?php if (staff_can('create', 'sale_review_meetings')) { ?>
                                        <a href="<?php echo admin_url('SaleReviewMeetings/salereviewmeeting'); ?>"
                                            class="btn btn-primary pull-left display-block mright5">
                                            <i class="fa-regular fa-plus tw-mr-1"></i>
                                            <?php echo _l('New Sale Review Meeting'); ?>
                                        </a>
                                    <?php } ?>
                                    <?php if (staff_can('edit', 'sale_review_meetings')) { ?>
                                        <a href="<?php echo admin_url('SaleReviewMeetings/salereviewmeeting/'); ?><?php echo $sale_meeting->id ?>"
                                            class="btn btn-primary pull-left display-block mright5">
                                            <i class="fa-regular fa-edit tw-mr-1"></i>
                                            <?php echo _l('Edit Sale Review Meeting'); ?>
                                        </a>
                                    <?php } ?>
                                    <?php if (staff_can('edit', 'sale_review_meeting_updates') || staff_can('create', 'sale_review_meeting_updates')) { ?>
                                            <a href="#sale_review_meeting_update_modal_<?php echo $sale_meeting->id ?>"
                                                    data-toggle="modal" class="btn btn-primary pull-left display-block mright5">
                                                    <i class="fa-regular fa-plus tw-mr-1"></i>
                                                    <?php echo _l('Add Meeting Update'); ?>
                                    </a>   
                                            
                                            










                                                      <!-- Sale Meeting Update Modal -->
                                                      <div class="modal fade"
                                                                                class="sale_review_meeting_update_modal_class"
                                                                                id="sale_review_meeting_update_modal_<?php echo $sale_meeting->id ?>"
                                                                                tabindex="-1" role="dialog"
                                                                                aria-labelledby="sale_review_meeting_update_modal_label">
                                                                                <div class="modal-dialog" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                            <h4 class="modal-title" id="sale_review_meeting_update_modal_label">
                                                                                                <?php echo _l('New Meeting Update'); ?>
                                                                                            </h4>
                                                                                        </div>
                                                                                    <?php echo form_open(admin_url('SaleReviewMeetings/sale_review_meeting_update') , ['id' => 'sale_review_meeting_update_form_' . $sale_meeting->id , 'class' => 'sale_review_meeting_update_form']); ?>
                                                                                    <div class="modal-body">
                                                                                        <div class="form-group">
                                                                                            <?php echo render_input('sale_review_meeting_id', '', $sale_meeting->id, 'hidden'); ?>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <?php echo render_date_input('date', 'Date', _d(date('Y-m-d'))); ?>
                                                                                        </div>
                                                                                        <br>
                                                                                        <br>
                                                                                        <div class="form-group">
                                                                                            <?php echo render_textarea('update_detail', 'Update Detail', ''); ?>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button" class="btn btn-default clear_data"
                                                                                            data-dismiss="modal">
                                                                                            <?php echo _l('close'); ?>
                                                                                        </button>
                                                                                        <button type="submit" class="btn btn-primary">
                                                                                            <?php echo _l('submit'); ?>
                                                                                        </button>
                                                                                    </div>
                                                                                    <?php echo form_close(); ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                            <!-- Sale Meeting Update Modal -->

                                    <?php } ?>
                    
                                    
                                    <?php if (staff_can('view',  'sale_review_meetings') && $next_sale_meeting_id) { ?>
                                    <a href="<?php echo admin_url(); ?>SaleReviewMeetings/view/<?php echo e($next_sale_meeting_id); ?>"
                                        class="btn btn-primary mright5 test pull-left display-block">
                                        <i class=" fa fa-arrow-right tw-mr-1"></i>
                                        <?php echo _l('Next'); ?></a>
                                    <?php } ?>

                            </div>
                        </div>
                </div>

                <div class="project-menu-panel tw-my-5">
                 
                    <?php $this->load->view('admin/sale_review_meetings/sale_meeting_overview'); ?>
                </div>


           

</div>

</div>
</div>




<div id="invoice_project"></div>
<div id="pre_invoice_project"></div>
<?php $this->load->view('admin/projects/milestone'); ?>
<?php $this->load->view('admin/projects/copy_settings'); ?>
<?php $this->load->view('admin/projects/_mark_tasks_finished'); ?>
<?php init_tail(); ?>
<!-- For invoices table -->
<script>
taskid = '<?php echo $this->input->get('taskid'); ?>';
</script>
<script>
var gantt_data = {};
<?php if (isset($gantt_data)) { ?>
gantt_data = <?php echo json_encode($gantt_data); ?>;
<?php } ?>
var discussion_id = $('input[name="discussion_id"]').val();
var discussion_user_profile_image_url = $('input[name="discussion_user_profile_image_url"]').val();
var current_user_is_admin = $('input[name="current_user_is_admin"]').val();
var visit_plan_id = $('input[name="visit_plan_id"]').val();
if (typeof(discussion_id) != 'undefined') {
    discussion_comments('#discussion-comments', discussion_id, 'regular');
}
$(function() {
    var project_progress_color =
        '<?php echo hooks()->apply_filters('admin_project_progress_color', '#84c529'); ?>';
    var circle = $('.project-progress').circleProgress({
        fill: {
            gradient: [project_progress_color, project_progress_color]
        }
    }).on('circle-animation-progress', function(event, progress, stepValue) {
        $(this).find('strong.project-percent').html(parseInt(100 * stepValue) + '<i>%</i>');
    });
});

function discussion_comments(selector, discussion_id, discussion_type) {
    var defaults = _get_jquery_comments_default_config(
        <?php echo json_encode(get_project_discussions_language_array()); ?>);
    var options = {
        // https://github.com/Viima/jquery-comments/pull/169
        wysiwyg_editor: {
            opts: {
                enable: true,
                is_html: true,
                container_id: 'editor-container',
                comment_index: 0,
            },
            init: function(textarea, content) {
                var comment_index = textarea.data('comment_index');
                var editorConfig = _simple_editor_config();
                editorConfig.setup = function(ed) {
                    initializeTinyMceMentions(ed, function () {
                        return $.getJSON(admin_url + 'projects/get_staff_names_for_mentions/' + project_id)
                    })

                    textarea.data('wysiwyg_editor', ed);

                    ed.on('change', function() {
                        var value = ed.getContent();
                        if (value !== ed._lastChange) {
                            ed._lastChange = value;
                            textarea.trigger('change');
                        }
                    });

                    ed.on('keyup', function() {
                        var value = ed.getContent();
                        if (value !== ed._lastChange) {
                            ed._lastChange = value;
                            textarea.trigger('change');
                        }
                    });

                    ed.on('Focus', function(e) {
                        setTimeout(function() {
                            textarea.trigger('click');
                        }, 500)
                    });

                    ed.on('init', function() {
                        if (content) ed.setContent(content);
                    })
                }
                
                editorConfig.content_style = 'span.mention {\
                     background-color: #eeeeee;\
                     padding: 3px;\
                }';
           
                var containerId = this.get_container_id(comment_index);
                tinyMCE.remove('#' + containerId);

                setTimeout(function() {
                    init_editor('#' + containerId, editorConfig)
                }, 100)
            },
            get_container: function(textarea) {
                if (!textarea.data('comment_index')) {
                    textarea.data('comment_index', ++this.opts.comment_index);
                }

                return $('<div/>', {
                    'id': this.get_container_id(this.opts.comment_index)
                });
            },
            get_contents: function(editor) {
                return editor.getContent();
            },
            on_post_comment: function(editor, evt) {
                editor.setContent('');
            },
            get_container_id: function(comment_index) {
                var container_id = this.opts.container_id;
                if (comment_index) container_id = container_id + "-" + comment_index;
                return container_id;
            }
        },
        currentUserIsAdmin: current_user_is_admin,
        getComments: function(success, error) {
            $.get(admin_url + 'projects/get_discussion_comments/' + discussion_id + '/' + discussion_type,
                function(response) {
                    success(response);
                }, 'json');
        },
        postComment: function(commentJSON, success, error) {
            $.ajax({
                type: 'post',
                url: admin_url + 'projects/add_discussion_comment/' + discussion_id + '/' +
                    discussion_type,
                data: commentJSON,
                success: function(comment) {
                    comment = JSON.parse(comment);
                    success(comment)
                },
                error: error
            });
        },
        putComment: function(commentJSON, success, error) {
            $.ajax({
                type: 'post',
                url: admin_url + 'projects/update_discussion_comment',
                data: commentJSON,
                success: function(comment) {
                    comment = JSON.parse(comment);
                    success(comment)
                },
                error: error
            });
        },
        deleteComment: function(commentJSON, success, error) {
            $.ajax({
                type: 'post',
                url: admin_url + 'projects/delete_discussion_comment/' + commentJSON.id,
                success: success,
                error: error
            });
        },
        uploadAttachments: function(commentArray, success, error) {
            var responses = 0;
            var successfulUploads = [];
            var serverResponded = function() {
                responses++;
                // Check if all requests have finished
                if (responses == commentArray.length) {
                    // Case: all failed
                    if (successfulUploads.length == 0) {
                        error();
                        // Case: some succeeded
                    } else {
                        successfulUploads = JSON.parse(successfulUploads);
                        success(successfulUploads)
                    }
                }
            }
            $(commentArray).each(function(index, commentJSON) {
                // Create form data
                var formData = new FormData();
                if (commentJSON.file.size && commentJSON.file.size > app
                    .max_php_ini_upload_size_bytes) {
                    alert_float('danger', "<?php echo _l('file_exceeds_max_filesize'); ?>");
                    serverResponded();
                } else {
                    $(Object.keys(commentJSON)).each(function(index, key) {
                        var value = commentJSON[key];
                        if (value) formData.append(key, value);
                    });

                    if (typeof(csrfData) !== 'undefined') {
                        formData.append(csrfData['token_name'], csrfData['hash']);
                    }
                    $.ajax({
                        url: admin_url + 'projects/add_discussion_comment/' + discussion_id +
                            '/' + discussion_type,
                        type: 'POST',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function(commentJSON) {
                            successfulUploads.push(commentJSON);
                            serverResponded();
                        },
                        error: function(data) {
                            var error = JSON.parse(data.responseText);
                            alert_float('danger', error.message);
                            serverResponded();
                        },
                    });
                }
            });
        }
    }
    var settings = $.extend({}, defaults, options);
    $(selector).comments(settings);
}
</script>
</body>

</html>