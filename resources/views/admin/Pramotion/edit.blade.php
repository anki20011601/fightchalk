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
    Edit Promotions
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.pramotion.update', $pramotion->id ) }}">
          <div class="form-group">
              @csrf
              @method('PATCH')
              <label for="country_name">Title:</label>
              <input type="text" class="form-control" name="title" value="{{ $pramotion->title }}"/>
          </div>
          <!-- <div class="form-group">
              <label for="cases">Details :</label>
              <input type="text" class="form-control" name="details" value="{{ $pramotion->details }}"/>
          </div> -->
          <button type="submit" class="btn btn-primary">Update</button>
      </form>
  </div>
</div>
@endsection