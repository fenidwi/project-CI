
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
        Products And Services        <small><?= cclang('new', ['Products And Services']); ?> </small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class=""><a  href="<?= site_url('administrator/products_services'); ?>">Products And Services</a></li>
        <li class="active"><?= cclang('new'); ?></li>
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
                            <h3 class="widget-user-username">Products And Services</h3>
                            <h5 class="widget-user-desc"><?= cclang('new', ['Products And Services']); ?></h5>
                            <hr>
                        </div>
                        <?= form_open('', [
                            'name'    => 'form_products_services', 
                            'class'   => 'form-horizontal form-step', 
                            'id'      => 'form_products_services', 
                            'enctype' => 'multipart/form-data', 
                            'method'  => 'POST'
                            ]); ?>
                         
                                                <div class="form-group ">
                            <label for="products_services_judul" class="col-sm-2 control-label">Judul 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_judul" id="products_services_judul" placeholder="Judul" value="<?= set_value('products_services_judul'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_subjudul" class="col-sm-2 control-label">Sub Judul 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_subjudul" id="products_services_subjudul" placeholder="Sub Judul" value="<?= set_value('products_services_subjudul'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_desk" class="col-sm-2 control-label">Deskripsi 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <textarea id="products_services_desk" name="products_services_desk" rows="5" class="textarea form-control"><?= set_value('products_services_desk'); ?></textarea>
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_pict1_teks" class="col-sm-2 control-label">Nama Gambar 1 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_pict1_teks" id="products_services_pict1_teks" placeholder="Nama Gambar 1" value="<?= set_value('products_services_pict1_teks'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="product_services_pict1" class="col-sm-2 control-label">Gambar1 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <div id="products_services_product_services_pict1_galery"></div>
                                <input class="data_file" name="products_services_product_services_pict1_uuid" id="products_services_product_services_pict1_uuid" type="hidden" value="<?= set_value('products_services_product_services_pict1_uuid'); ?>">
                                <input class="data_file" name="products_services_product_services_pict1_name" id="products_services_product_services_pict1_name" type="hidden" value="<?= set_value('products_services_product_services_pict1_name'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_pict2_teks" class="col-sm-2 control-label">Nama Gambar 2 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_pict2_teks" id="products_services_pict2_teks" placeholder="Nama Gambar 2" value="<?= set_value('products_services_pict2_teks'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_pict2" class="col-sm-2 control-label">Gambar 2 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <div id="products_services_products_services_pict2_galery"></div>
                                <input class="data_file" name="products_services_products_services_pict2_uuid" id="products_services_products_services_pict2_uuid" type="hidden" value="<?= set_value('products_services_products_services_pict2_uuid'); ?>">
                                <input class="data_file" name="products_services_products_services_pict2_name" id="products_services_products_services_pict2_name" type="hidden" value="<?= set_value('products_services_products_services_pict2_name'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_pict3" class="col-sm-2 control-label">Gambar 3 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <div id="products_services_products_services_pict3_galery"></div>
                                <input class="data_file" name="products_services_products_services_pict3_uuid" id="products_services_products_services_pict3_uuid" type="hidden" value="<?= set_value('products_services_products_services_pict3_uuid'); ?>">
                                <input class="data_file" name="products_services_products_services_pict3_name" id="products_services_products_services_pict3_name" type="hidden" value="<?= set_value('products_services_products_services_pict3_name'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_button1_teks" class="col-sm-2 control-label">Nama Button 1 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_button1_teks" id="products_services_button1_teks" placeholder="Nama Button 1" value="<?= set_value('products_services_button1_teks'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_button1_link" class="col-sm-2 control-label">Link Button 1 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_button1_link" id="products_services_button1_link" placeholder="Link Button 1" value="<?= set_value('products_services_button1_link'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_button2_teks" class="col-sm-2 control-label">Nama Button 2 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_button2_teks" id="products_services_button2_teks" placeholder="Nama Button 2" value="<?= set_value('products_services_button2_teks'); ?>">
                                <small class="info help-block">
                                </small>
                            </div>
                        </div>
                                                 
                                                <div class="form-group ">
                            <label for="products_services_button2_link" class="col-sm-2 control-label">Link Button 2 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="products_services_button2_link" id="products_services_button2_link" placeholder="Link Button 2" value="<?= set_value('products_services_button2_link'); ?>">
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
<!-- Page script -->
<script>
    $(document).ready(function(){

                          
      $('#btn_cancel').click(function(){
        swal({
            title: "<?= cclang('are_you_sure'); ?>",
            text: "<?= cclang('data_to_be_deleted_can_not_be_restored'); ?>",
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
              window.location.href = BASE_URL + 'administrator/products_services';
            }
          });
    
        return false;
      }); /*end btn cancel*/
    
      $('.btn_save').click(function(){
        $('.message').fadeOut();
            
        var form_products_services = $('#form_products_services');
        var data_post = form_products_services.serializeArray();
        var save_type = $(this).attr('data-stype');

        data_post.push({name: 'save_type', value: save_type});
    
        $('.loading').show();
    
        $.ajax({
          url: BASE_URL + '/administrator/products_services/add_save',
          type: 'POST',
          dataType: 'json',
          data: data_post,
        })
        .done(function(res) {
          $('form').find('.form-group').removeClass('has-error');
          $('.steps li').removeClass('error');
          $('form').find('.error-input').remove();
          if(res.success) {
            var id_product_services_pict1 = $('#products_services_product_services_pict1_galery').find('li').attr('qq-file-id');
            var id_products_services_pict2 = $('#products_services_products_services_pict2_galery').find('li').attr('qq-file-id');
            var id_products_services_pict3 = $('#products_services_products_services_pict3_galery').find('li').attr('qq-file-id');
            
            if (save_type == 'back') {
              window.location.href = res.redirect;
              return;
            }
    
            $('.message').printMessage({message : res.message});
            $('.message').fadeIn();
            resetForm();
            if (typeof id_product_services_pict1 !== 'undefined') {
                    $('#products_services_product_services_pict1_galery').fineUploader('deleteFile', id_product_services_pict1);
                }
            if (typeof id_products_services_pict2 !== 'undefined') {
                    $('#products_services_products_services_pict2_galery').fineUploader('deleteFile', id_products_services_pict2);
                }
            if (typeof id_products_services_pict3 !== 'undefined') {
                    $('#products_services_products_services_pict3_galery').fineUploader('deleteFile', id_products_services_pict3);
                }
            $('.chosen option').prop('selected', false).trigger('chosen:updated');
                
          } else {
            if (res.errors) {
                
                $.each(res.errors, function(index, val) {
                    $('form #'+index).parents('.form-group').addClass('has-error');
                    $('form #'+index).parents('.form-group').find('small').prepend(`
                      <div class="error-input">`+val+`</div>
                      `);
                });
                $('.steps li').removeClass('error');
                $('.content section').each(function(index, el) {
                    if ($(this).find('.has-error').length) {
                        $('.steps li:eq('+index+')').addClass('error').find('a').trigger('click');
                    }
                });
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

       $('#products_services_product_services_pict1_galery').fineUploader({
          template: 'qq-template-gallery',
          request: {
              endpoint: BASE_URL + '/administrator/products_services/upload_product_services_pict1_file',
              params : params
          },
          deleteFile: {
              enabled: true, 
              endpoint: BASE_URL + '/administrator/products_services/delete_product_services_pict1_file',
          },
          thumbnails: {
              placeholders: {
                  waitingPath: BASE_URL + '/asset/fine-upload/placeholders/waiting-generic.png',
                  notAvailablePath: BASE_URL + '/asset/fine-upload/placeholders/not_available-generic.png'
              }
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
                   var uuid = $('#products_services_product_services_pict1_galery').fineUploader('getUuid', id);
                   $('#products_services_product_services_pict1_uuid').val(uuid);
                   $('#products_services_product_services_pict1_name').val(xhr.uploadName);
                } else {
                   toastr['error'](xhr.error);
                }
              },
              onSubmit : function(id, name) {
                  var uuid = $('#products_services_product_services_pict1_uuid').val();
                  $.get(BASE_URL + '/administrator/products_services/delete_product_services_pict1_file/' + uuid);
              },
              onDeleteComplete : function(id, xhr, isError) {
                if (isError == false) {
                  $('#products_services_product_services_pict1_uuid').val('');
                  $('#products_services_product_services_pict1_name').val('');
                }
              }
          }
      }); /*end product_services_pict1 galery*/
                     var params = {};
       params[csrf] = token;

       $('#products_services_products_services_pict2_galery').fineUploader({
          template: 'qq-template-gallery',
          request: {
              endpoint: BASE_URL + '/administrator/products_services/upload_products_services_pict2_file',
              params : params
          },
          deleteFile: {
              enabled: true, 
              endpoint: BASE_URL + '/administrator/products_services/delete_products_services_pict2_file',
          },
          thumbnails: {
              placeholders: {
                  waitingPath: BASE_URL + '/asset/fine-upload/placeholders/waiting-generic.png',
                  notAvailablePath: BASE_URL + '/asset/fine-upload/placeholders/not_available-generic.png'
              }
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
                   var uuid = $('#products_services_products_services_pict2_galery').fineUploader('getUuid', id);
                   $('#products_services_products_services_pict2_uuid').val(uuid);
                   $('#products_services_products_services_pict2_name').val(xhr.uploadName);
                } else {
                   toastr['error'](xhr.error);
                }
              },
              onSubmit : function(id, name) {
                  var uuid = $('#products_services_products_services_pict2_uuid').val();
                  $.get(BASE_URL + '/administrator/products_services/delete_products_services_pict2_file/' + uuid);
              },
              onDeleteComplete : function(id, xhr, isError) {
                if (isError == false) {
                  $('#products_services_products_services_pict2_uuid').val('');
                  $('#products_services_products_services_pict2_name').val('');
                }
              }
          }
      }); /*end products_services_pict2 galery*/
                     var params = {};
       params[csrf] = token;

       $('#products_services_products_services_pict3_galery').fineUploader({
          template: 'qq-template-gallery',
          request: {
              endpoint: BASE_URL + '/administrator/products_services/upload_products_services_pict3_file',
              params : params
          },
          deleteFile: {
              enabled: true, 
              endpoint: BASE_URL + '/administrator/products_services/delete_products_services_pict3_file',
          },
          thumbnails: {
              placeholders: {
                  waitingPath: BASE_URL + '/asset/fine-upload/placeholders/waiting-generic.png',
                  notAvailablePath: BASE_URL + '/asset/fine-upload/placeholders/not_available-generic.png'
              }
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
                   var uuid = $('#products_services_products_services_pict3_galery').fineUploader('getUuid', id);
                   $('#products_services_products_services_pict3_uuid').val(uuid);
                   $('#products_services_products_services_pict3_name').val(xhr.uploadName);
                } else {
                   toastr['error'](xhr.error);
                }
              },
              onSubmit : function(id, name) {
                  var uuid = $('#products_services_products_services_pict3_uuid').val();
                  $.get(BASE_URL + '/administrator/products_services/delete_products_services_pict3_file/' + uuid);
              },
              onDeleteComplete : function(id, xhr, isError) {
                if (isError == false) {
                  $('#products_services_products_services_pict3_uuid').val('');
                  $('#products_services_products_services_pict3_name').val('');
                }
              }
          }
      }); /*end products_services_pict3 galery*/
              
 
       

      
    
    
    }); /*end doc ready*/
</script>