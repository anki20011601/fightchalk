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
    Create Sportbooks
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.vpmreview.store') }}" enctype="multipart/form-data">
        @csrf
        @method('POST')
          <div class="form-group">        
              <label for="logo">Logo</label>
              <input type="file" class="form-control" name="logo" id="logo">
          </div>
          <div class="form-group">        
              <label for="title">Title:</label>
              <input type="text" class="form-control" name="title" id="title">
          </div>
      
          <div class="form-group">        
              <label for="description">Description:</label>
              <textarea name="description" id="description" class="form-control text-editor" rows="5"
											></textarea>
          </div>
         
          <div class="form-group">        
              <label for="offer">Offer:</label>
              <input type="text" class="form-control" name="offer" id="offer">
          </div>
          <div class="form-group">        
              <label for="Content1">Review:</label>
              <input type="text" class="form-control" name="content1" id="Content1">
          </div>
          <div class="form-group">        
              <label for="content2">Play Now:</label>
              <input type="text" class="form-control" name="content2" id="content2">
          </div>    

          <button type="submit" class="btn btn-primary">Submit</button>
      </form>
  </div>
</div>

<script>
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection