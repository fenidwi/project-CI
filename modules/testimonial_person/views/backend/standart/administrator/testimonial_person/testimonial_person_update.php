

<!-- Fine Uploader Gallery CSS file
    ====================================================================== -->
<link href="<?= BASE_ASSET; ?>/fine-upload/fine-uploader-gallery.min.css" rel="stylesheet">
<!-- Fine Uploader jQuery JS file
    ====================================================================== -->
<script src="<?= BASE_ASSET; ?>/fine-upload/jquery.fine-uploader.js"></script>
<?php $this->load->view('core_template/fine_upload'); ?>
<script src="<?= BASE_ASSET; ?>/js/jquery.hotkeys.js"></script>
<script type="text/javascript">
    function domo(){
     
       // Binding keys
       $('*').bind('keydown', 'Ctrl+s', function assets() {
          $('#btn_save').trigger('click');
           return false;
       });
    
       $('*').bind('keydown', 'Ctrl+x', function assets() {
          $('#btn_cancel').trigger('click');
           return false;
       });
    
      $('*').bind('keydown', 'Ctrl+d', function assets() {
          $('.btn_save_back').trigger('click');
           return false;
       });
        
    }
    
    jQuery(document).ready(domo);
</script>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Testimonial Person        <small>Edit Testimonial Person</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class=""><a  href="<?= site_url('administrator/testimonial_person'); ?>">Testimonial Person</a></li>
        <li class="active">Edit</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <div class="row" >
        <div class="col-md-12">
            <div class="box box-warning">
                <div class="box-body ">
                    <!-- Widget: user widget style 1 -->
                    <div class="box box-widget widget-user-2">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header ">
                            <div class="widget-user-image">
                                <img class="img-circle" src="<?= BASE_ASSET; ?>/img/add2.png" alt="User Avatar">
                            </div>
                            <!-- /.widget-user-image -->
                            <h3 class="widget-user-username">Testimonial Person</h3>
                            <h5 class="widget-user-desc">Edit Testimonial Person</h5>
                            <hr>
                        </div>
                        <?= form_open(base_url('administrator/testimonial_person/edit_save/'.$this->uri->segment(4)), [
                            'name'    => 'form_testimonial_person', 
                            'class'   => 'form-horizontal form-step', 
                            'id'      => 'form_testimonial_person', 
                            'method'  => 'POST'
                            ]); ?>
                         
                                                <div class="form-group ">
                            <label for="testimonial_person_no" class="col-sm-2 control-label">No Item 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="testimonial_person_no" id="testimonial_person_no" placeholder="No Item" value="<?= set_value('testimonial_person_no', $testimonial_person->testimonial_person_no); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="testimonial_person_icon" class="col-sm-2 control-label">Icon 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <div id="testimonial_person_testimonial_person_icon_galery"></div>
                                <input class="data_file data_file_uuid" name="testimonial_person_testimonial_person_icon_uuid" id="testimonial_person_testimonial_person_icon_uuid" type="hidden" value="<?= set_value('testimonial_person_testimonial_person_icon_uuid'); ?>">
                                <input class="data_file" name="testimonial_person_testimonial_person_icon_name" id="testimonial_person_testimonial_person_icon_name" type="hidden" value="<?= set_value('testimonial_person_testimonial_person_icon_name', $testimonial_person->testimonial_person_icon); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                  
                                                <div class="form-group ">
                            <label for="testimonial_person_foto" class="col-sm-2 control-label">Foto 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <div id="testimonial_person_testimonial_person_foto_galery"></div>
                                <input class="data_file data_file_uuid" name="testimonial_person_testimonial_person_foto_uuid" id="testimonial_person_testimonial_person_foto_uuid" type="hidden" value="<?= set_value('testimonial_person_testimonial_person_foto_uuid'); ?>">
                                <input class="data_file" name="testimonial_person_testimonial_person_foto_name" id="testimonial_person_testimonial_person_foto_name" type="hidden" value="<?= set_value('testimonial_person_testimonial_person_foto_name', $testimonial_person->testimonial_person_foto); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                  
                                                <div class="form-group ">
                            <label for="testimonial_person_nama" class="col-sm-2 control-label">Nama 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="testimonial_person_nama" id="testimonial_person_nama" placeholder="Nama" value="<?= set_value('testimonial_person_nama', $testimonial_person->testimonial_person_nama); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="testimonial_person_jabatan" class="col-sm-2 control-label">Jabatan 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="testimonial_person_jabatan" id="testimonial_person_jabatan" placeholder="Jabatan" value="<?= set_value('testimonial_person_jabatan', $testimonial_person->testimonial_person_jabatan); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="testimonial_person_pesan" class="col-sm-2 control-label">Pesan 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <textarea id="testimonial_person_pesan" name="testimonial_person_pesan" rows="10" cols="80"> <?= set_value('testimonial_person_pesan', $testimonial_person->testimonial_person_pesan); ?></textarea>
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                
                                                 <div class="message"></div>
                                                <div class="row-fluid col-md-7 container-button-bottom">
                            <button class="btn btn-flat btn-primary btn_save btn_action" id="btn_save" data-stype='stay' title="<?= cclang('save_button'); ?> (Ctrl+s)">
                            <i class="fa fa-save" ></i> <?= cclang('save_button'); ?>
                            </button>
                            <a class="btn btn-flat btn-info btn_save btn_action btn_save_back" id="btn_save" data-stype='back' title="<?= cclang('save_and_go_the_list_button'); ?> (Ctrl+d)">
                            <i class="ion ion-ios-list-outline" ></i> <?= cclang('save_and_go_the_list_button'); ?>
                            </a>
                            <a class="btn btn-flat btn-default btn_action" id="btn_cancel" title="<?= cclang('cancel_button'); ?> (Ctrl+x)">
                            <i class="fa fa-undo" ></i> <?= cclang('cancel_button'); ?>
                            </a>
                            <span class="loading loading-hide">
                            <img src="<?= BASE_ASSET; ?>/img/loading-spin-primary.svg"> 
                            <i><?= cclang('loading_saving_data'); ?></i>
                            </span>
                        </div>
                                                 <?= form_close(); ?>
                    </div>
                </div>
                <!--/box body -->
            </div>
            <!--/box -->
        </div>
    </div>
</section>
<!-- /.content -->
<script src="<?= BASE_ASSET; ?>ckeditor/ckeditor.js"></script>
<!-- Page script -->
<script>
    $(document).ready(function(){
       
      
      CKEDITOR.replace('testimonial_person_pesan'); 
      var testimonial_person_pesan = CKEDITOR.instances.testimonial_person_pesan;
                   
      $('#btn_cancel').click(function(){
        swal({
            title: "Are you sure?",
            text: "the data that you have created will be in the exhaust!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
            closeOnConfirm: true,
            closeOnCancel: true
          },
          function(isConfirm){
            if (isConfirm) {
              window.location.href = BASE_URL + 'administrator/testimonial_person';
            }
          });
    
        return false;
      }); /*end btn cancel*/
    
      $('.btn_save').click(function(){
        $('.message').fadeOut();
        $('#testimonial_person_pesan').val(testimonial_person_pesan.getData());
                    
        var form_testimonial_person = $('#form_testimonial_person');
        var data_post = form_testimonial_person.serializeArray();
        var save_type = $(this).attr('data-stype');
        data_post.push({name: 'save_type', value: save_type});
    
        $('.loading').show();
    
        $.ajax({
          url: form_testimonial_person.attr('action'),
          type: 'POST',
          dataType: 'json',
          data: data_post,
        })
        .done(function(res) {
          $('form').find('.form-group').removeClass('has-error');
          $('form').find('.error-input').remove();
          $('.steps li').removeClass('error');
          if(res.success) {
            var id = $('#testimonial_person_image_galery').find('li').attr('qq-file-id');
            if (save_type == 'back') {
              window.location.href = res.redirect;
              return;
            }
    
            $('.message').printMessage({message : res.message});
            $('.message').fadeIn();
            $('.data_file_uuid').val('');
    
          } else {
            if (res.errors) {
               parseErrorField(res.errors);
            }
            $('.message').printMessage({message : res.message, type : 'warning'});
          }
    
        })
        .fail(function() {
          $('.message').printMessage({message : 'Error save data', type : 'warning'});
        })
        .always(function() {
          $('.loading').hide();
          $('html, body').animate({ scrollTop: $(document).height() }, 2000);
        });
    
        return false;
      }); /*end btn save*/
      
                     var params = {};
       params[csrf] = token;

       $('#testimonial_person_testimonial_person_icon_galery').fineUploader({
          template: 'qq-template-gallery',
          request: {
              endpoint: BASE_URL + '/administrator/testimonial_person/upload_testimonial_person_icon_file',
              params : params
          },
          deleteFile: {
              enabled: true, // defaults to false
              endpoint: BASE_URL + '/administrator/testimonial_person/delete_testimonial_person_icon_file'
          },
          thumbnails: {
              placeholders: {
                  waitingPath: BASE_URL + '/asset/fine-upload/placeholders/waiting-generic.png',
                  notAvailablePath: BASE_URL + '/asset/fine-upload/placeholders/not_available-generic.png'
              }
          },
           session : {
             endpoint: BASE_URL + 'administrator/testimonial_person/get_testimonial_person_icon_file/<?= $testimonial_person->testimonial_person_id; ?>',
             refreshOnRequest:true
           },
          multiple : false,
          validation: {
              allowedExtensions: ["*"],
              sizeLimit : 0,
                        },
          showMessage: function(msg) {
              toastr['error'](msg);
          },
          callbacks: {
              onComplete : function(id, name, xhr) {
                if (xhr.success) {
                   var uuid = $('#testimonial_person_testimonial_person_icon_galery').fineUploader('getUuid', id);
                   $('#testimonial_person_testimonial_person_icon_uuid').val(uuid);
                   $('#testimonial_person_testimonial_person_icon_name').val(xhr.uploadName);
                } else {
                   toastr['error'](xhr.error);
                }
              },
              onSubmit : function(id, name) {
                  var uuid = $('#testimonial_person_testimonial_person_icon_uuid').val();
                  $.get(BASE_URL + '/administrator/testimonial_person/delete_testimonial_person_icon_file/' + uuid);
              },
              onDeleteComplete : function(id, xhr, isError) {
                if (isError == false) {
                  $('#testimonial_person_testimonial_person_icon_uuid').val('');
                  $('#testimonial_person_testimonial_person_icon_name').val('');
                }
              }
          }
      }); /*end testimonial_person_icon galey*/
                            var params = {};
       params[csrf] = token;

       $('#testimonial_person_testimonial_person_foto_galery').fineUploader({
          template: 'qq-template-gallery',
          request: {
              endpoint: BASE_URL + '/administrator/testimonial_person/upload_testimonial_person_foto_file',
              params : params
          },
          deleteFile: {
              enabled: true, // defaults to false
              endpoint: BASE_URL + '/administrator/testimonial_person/delete_testimonial_person_foto_file'
          },
          thumbnails: {
              placeholders: {
                  waitingPath: BASE_URL + '/asset/fine-upload/placeholders/waiting-generic.png',
                  notAvailablePath: BASE_URL + '/asset/fine-upload/placeholders/not_available-generic.png'
              }
          },
           session : {
             endpoint: BASE_URL + 'administrator/testimonial_person/get_testimonial_person_foto_file/<?= $testimonial_person->testimonial_person_id; ?>',
             refreshOnRequest:true
           },
          multiple : false,
          validation: {
              allowedExtensions: ["*"],
              sizeLimit : 0,
                        },
          showMessage: function(msg) {
              toastr['error'](msg);
          },
          callbacks: {
              onComplete : function(id, name, xhr) {
                if (xhr.success) {
                   var uuid = $('#testimonial_person_testimonial_person_foto_galery').fineUploader('getUuid', id);
                   $('#testimonial_person_testimonial_person_foto_uuid').val(uuid);
                   $('#testimonial_person_testimonial_person_foto_name').val(xhr.uploadName);
                } else {
                   toastr['error'](xhr.error);
                }
              },
              onSubmit : function(id, name) {
                  var uuid = $('#testimonial_person_testimonial_person_foto_uuid').val();
                  $.get(BASE_URL + '/administrator/testimonial_person/delete_testimonial_person_foto_file/' + uuid);
              },
              onDeleteComplete : function(id, xhr, isError) {
                if (isError == false) {
                  $('#testimonial_person_testimonial_person_foto_uuid').val('');
                  $('#testimonial_person_testimonial_person_foto_name').val('');
                }
              }
          }
      }); /*end testimonial_person_foto galey*/
              
       
       

      async function chain(){
      }
       
      chain();


    
    
    }); /*end doc ready*/
</script>