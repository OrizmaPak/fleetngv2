@extends('layouts/contentLayoutMaster')

@section('title', 'Edit User')

@section('vendor-style')
{{-- vendor css files --}}
<link rel="stylesheet" href="{{ asset(mix('vendors/css/tables/datatable/dataTables.bootstrap4.min.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('vendors/css/tables/datatable/responsive.bootstrap4.min.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('vendors/css/pickers/flatpickr/flatpickr.min.css')) }}">
@endsection

@section('page-style')
{{-- Page Css files --}}
<link rel="stylesheet" type="text/css" href="{{asset('css/base/plugins/forms/pickers/form-flat-pickr.css')}}">
<link href="{{ asset('editor/css/summernote-bs4.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('css/croppie.css')}}">
@endsection


@section('content')
<x-fleetng.page-heading>@yield('title')</x-fleetng.page-heading>
<x-fleetng.feedback />

<!-- Ajax Sourced Server-side -->
<section id="ajax-datatable">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header border-bottom">
          <h4 class="card-title">Edit User</h4>
          <a href="{{ route('user-list') }}" class="btn btn-outline-dark mr-1"><i data-feather='chevron-left'></i> Back</a>
        </div>
        @if(Session::get('fail'))
        <div class="demo-spacing-0">
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="alert-body">
              {{ Session::get('fail') }}
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        </div>
        @endif
        <br>
        <div class="card-body">
          <form class="form form-horizontal" method="POST" action="{{ route('superadmin-edit-user',$user_details['id']) }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-12">
                <div class="col-12">
                  <div class="form-group row">
                    <div class="col-sm-3 col-form-label">
                      <label for="slider_image_head_two">Full Name*</label>
                    </div>
                    <div class="col-sm-5">
                      <input type="text" id="first_name" class="form-control" name="first_name" placeholder="First Name*" value="{{$user_details['first_name']}}" required="" />
                    </div>
                    <div class="col-sm-4">
                      <input type="text" id="last_name" class="form-control" name="last_name" placeholder="Last Name" value="{{$user_details['last_name']}}" />
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group row">
                    <div class="col-sm-3 col-form-label">
                      <label for="slider_image_head_two">Phone Number*</label>
                    </div>
                    <div class="col-sm-9">
                      <input type="number" id="phone" class="form-control" name="phone" placeholder="Phone Number" value="{{$user_details['phone']}}"  required="" />
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group row">
                    <div class="col-sm-3 col-form-label">
                      <label for="slider_image_head_two">Email*</label>
                    </div>
                    <div class="col-sm-9">
                      <input type="email" id="email" class="form-control" name="email" placeholder="email" value="{{$user_details['email']}}"/>
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group row">
                    <div class="col-sm-3 col-form-label">
                      <label for="slider_image_head_two">Merchant*</label>
                    </div>
                    <div class="col-sm-9">
                    <select class="form-control" name="merchant" id="merchant" required>
                      <option value="">Select Merchant</option>
                      @if(isset($merchant_details))
                     @foreach($merchant_details as $merchant)
                      <option value="{{ $merchant['id'] }}" {{$merchant['id'] == $user_details['merchant_assigned']  ? 'selected' : ''}}> {{ $merchant['merchant_id'] }} - {{ $merchant['merchant_name'] }}</option>
                      @endforeach
                      @endif
                    </select>
                      @if ($errors->has('merchant'))
                      <span class="text-danger mb-2 float-left"> *{{ $errors->first('merchant') }}</span><br>
                      @endif
                    </div>
                  </div>
                </div>
                <!-- <div class="col-12">
                  <div class="form-group row">
                    <div class="col-sm-3 col-form-label">
                      <label for="slider_image_head_two">Photo</label>
                    </div>
                    <div class="col-sm-9">
                      <img src="{{$user_details['photo']}}" height="100"> <br><br>
                      <input type="file" name="photo" id="profile_image" class="form-control" onchange="preview_image(this)">
                    </div>
                  </div>
                </div> -->
                <!-- <div class="col-12">
                  <div class="form-group row">
                    <div class="col-sm-3 col-form-label">
                      <label for="slider_image_head_two">Crop Image</label>
                    </div>
                    <div class="col-sm-9">
                      <div class="row align-items-center">
                    <div class="col-sm-5">
                      <div id="pre_image" style="width:350px"></div>
                    </div>
                    <div class="col-sm-3">
                      <center class="block-1-line-height"><a href="javascript::void(0);" class="btn btn-info crop_image mt-10">Crop</a></center>
                    </div>
                    <div class="col-sm-4">
                      <div id="crop_image_view" class="block-2-line-height" name=""></div>
                    </div>
                  </div>
                  <span id="alert_crop_image" class="text-danger"></span>
                  <input type="hidden" name="crop_image_id" id="crop_image_id" value="" required="">
                    </div>
                  </div>
                </div> -->
                <div class="col-12"><div class="form-group row"><div class="col-sm-3 col-form-label"><label for="staff-password">New password (optional)</label></div><div class="col-sm-9"><input type="password" id="staff-password" name="password" class="form-control" minlength="8" maxlength="128" autocomplete="new-password" ><small>At least 8 characters.</small></div></div></div>
                <div class="col-12"><div class="form-group row"><div class="col-sm-3 col-form-label"><label for="staff-password-confirmation">Confirm password</label></div><div class="col-sm-9"><input type="password" id="staff-password-confirmation" name="password_confirmation" class="form-control" minlength="8" maxlength="128" autocomplete="new-password" ></div></div></div>
                <div class="col-sm-9 offset-sm-3">
                  <button type="submit" class="btn btn-primary mr-1">Update</button>
                  <a href="{{ route('user-list') }}" class="btn btn-danger mr-1">Cancel</a>
                </div>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!--/ Ajax Sourced Server-side -->

@endsection


@section('vendor-script')
{{-- vendor files --}}
<script src="{{ asset(mix('vendors/js/tables/datatable/jquery.dataTables.min.js')) }}"></script>
<script src="{{ asset(mix('vendors/js/tables/datatable/datatables.bootstrap4.min.js')) }}"></script>
<script src="{{ asset(mix('vendors/js/tables/datatable/dataTables.responsive.min.js')) }}"></script>
<script src="{{ asset(mix('vendors/js/tables/datatable/responsive.bootstrap4.js')) }}"></script>
<script src="{{ asset(mix('vendors/js/pickers/flatpickr/flatpickr.min.js')) }}"></script>
@endsection

@section('page-script')

<script src="{{URL::to('js/jquery.imgareaselect.js')}}"></script>
<script src="{{URL::to('js/croppie.js')}}"></script>

<script src="{{ asset('editor/js/summernote-bs4.js') }}"></script>
<script type="text/javascript">
    //  this function show selected sidebar active
    $('#admin_user_list').addClass('active');

  //this function show crop image 
  $uploadCrop = $('#pre_image').croppie({
    enableExif: true,
    viewport: {
      width: 100,
      height: 100,
      type: 'circle'
    },
    boundary: {
      width: 200,
      height: 200
    }
  });

  function preview_image(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $uploadCrop.croppie('bind', {
          url: e.target.result
        }).then(function() {
          console.log('jQuery bind complete');
        })
        // $('#pre_image').attr('src', e.target.result);
      }

      reader.readAsDataURL(input.files[0]);
    }

  } //close preview_image function


  $('.crop_image').on('click', function(ev) {

    $uploadCrop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(resp) {
      html = '<img src="' + resp + '"/>';
      $('#crop_image_view').html(html);
      $('#crop_image_id').val(resp);
    });
  }); 


  $(document).ready(function() {
    $('.summernote').summernote({
      height: 200,
    });
  });
</script>
{{-- Page js files --}}
<script type="text/javascript">


</script>
@endsection
