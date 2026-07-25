@extends('layouts.admin-app')
@section('content')
<style>
  .uper {
    margin-top: 40px;
    padding-left: 256px;
  }
</style>
<div class="card uper">
  <div class="card-header">
    Create Promotions
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.pramotion.store') }}">
        @csrf
        @method('POST')
          <div class="form-group">        
              <label for="country_name">Title:</label>
              <input type="text" class="form-control" name="title"/>
          </div>
          <!-- <div class="form-group">
              <label for="cases">Detail :</label>
              <input type="text" class="form-control" name="details"/>
          </div> -->
          <button type="submit" class="btn btn-primary">Submit</button>
      </form>
  </div>
</div>
@endsection