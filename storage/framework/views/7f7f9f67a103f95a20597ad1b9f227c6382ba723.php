<?php $__env->startSection('title', '| Product Items'); ?>
<?php $__env->startSection('page_name', 'Product Items'); ?>
<?php $__env->startSection('section_name', 'Add Product Item'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?php echo $__env->yieldContent('page_name'); ?></h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <!-- <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol> -->
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->

      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-12 connectedSortable">
          <!-- Custom tabs (Charts with tabs)-->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="fas fa-dolly-flatbed"></i>
                <?php echo $__env->yieldContent('section_name'); ?>
              </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <?php if(count($errors) > 0): ?>
              <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                  <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($error); ?></li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
              </div>
              <?php endif; ?>
              <br />

              <?php echo Form::open(array('route' => 'product-items.store','method'=>'POST', 'enctype'=>'multipart/form-data')); ?>

              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Product Code:</strong>
                    <?php echo Form::text('product_code', null, array('placeholder' => 'Product Code','class' => 'form-control')); ?>

                    <?php if($errors->has('product_code')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('product_code')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Name:</strong>
                    <?php echo Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')); ?>

                    <?php if($errors->has('name')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('name')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Category:</strong>
                    <?php echo e(Form::select('category_id', $categories, null,['class' => 'form-control','id'=>'category_id','required'])); ?>

                    <?php if($errors->has('category_id')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('category_id')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Base Material:</strong>
                    <?php echo e(Form::select('base_material', $baseMaterials, null,['class' => 'form-control','id'=>'base_material','placeholder' => 'Select Base Material'])); ?>

                    <?php if($errors->has('base_material')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('base_material')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Heights:</strong>
                    <div id="heights-wrapper">
                      <div class="input-group mb-2">
                        <input type="text" name="heights[]" class="form-control" placeholder='Example: 8", 10", 12"' />
                        <div class="input-group-append">
                          <button type="button" class="btn btn-danger remove-height" style="display:none;">Remove</button>
                        </div>
                      </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-info" id="add-height">+ Add Height</button>
                    <?php if($errors->has('heights') || $errors->has('heights.*')): ?>
                    <span class="invalid-feedback d-block" role="alert">
                      <strong><?php echo e($errors->first('heights') ?: $errors->first('heights.*')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Select Thumbnail Image (Recommended: 1200 X 1200 px, square):</strong>
                    <br />
                    <input type="file" name="service_image" required>
                    <small class="form-text text-muted">Use a square image for best display on product list and product detail pages.</small>
                    <?php if($errors->has('service_image')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('service_image')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Description:</strong>
                    <?php echo Form::textarea('description', null, array('placeholder' => 'Item description','class' => 'form-control', 'required')); ?>

                    <?php if($errors->has('description')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('description')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div>


                <!-- <div class="col-xs-12 col-sm-12 col-md-6">
                  <div class="form-group">
                    <strong>Related Products:</strong>
                    <?php echo e(Form::select('related_products[]', $products,'' , ['class' => 'form-control', 'id' => 'product_id', 'name'=>'product_id[]','multiple' => 'multiple'])); ?>

                    <?php if($errors->has('product_id')): ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($errors->first('product_id')); ?></strong>
                    </span>
                    <?php endif; ?>
                  </div>
                </div> -->





                <div class="col-xs-12 col-sm-12 col-md-6">
                  <div class="form-group">
                    <?php echo e(Form::label('active', 'Active')); ?>

                    <?php echo e(Form::checkbox('active', 1, true)); ?>

                  </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 text-left">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </div>
              <?php echo Form::close(); ?>



            </div>
          </div>
        </section>
      </div>
    </div>
  </section>
</div>
<script type="text/javascript">
  $(document).ready(function() {
    if (typeof CKEDITOR !== 'undefined' && document.getElementById('description')) {
      CKEDITOR.replace('description');
    }

    if (document.getElementById('product_id')) {
      $('#product_id').select2();
    }

    $('#add-height').on('click', function() {
      $('#heights-wrapper').append(
        '<div class="input-group mb-2">' +
        '<input type="text" name="heights[]" class="form-control" placeholder=\'Example: 8", 10", 12"\' />' +
        '<div class="input-group-append">' +
        '<button type="button" class="btn btn-danger remove-height">Remove</button>' +
        '</div>' +
        '</div>'
      );
    });

    $(document).on('click', '.remove-height', function() {
      $(this).closest('.input-group').remove();
    });
  });
</script>
<style>
  .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
  }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/kadson/resources/views/backend/product_items/create.blade.php ENDPATH**/ ?>