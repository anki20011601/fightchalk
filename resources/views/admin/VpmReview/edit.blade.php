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
    Edit Sportbooks
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.vpmreview.update', $vpm->id ) }}" enctype="multipart/form-data">
      @csrf
              @method('PATCH') 
                <div class="form-group">
                    <label for="logo">Logo</label>
                    <img src="{{ asset('flag/' . $vpm->logo) }}" alt="Player One Flag"  style="width: 100px; height: 100px;">
                    <input type="file" class="form-control" name="logo" id="logo">
                </div>
                
                <div class="form-group">        
                    <label for="title">Title:</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ $vpm->title }}">
                </div>
            
                <div class="form-group">        
                    <label for="description">Description:</label>
                    <textarea name="description" id="description" class="form-control text-editor" rows="5"
											>{{ $vpm->description }}</textarea>
                  </div>
                
                <div class="form-group">        
                    <label for="offer">Offer:</label>
                    <input type="text" class="form-control" name="offer" id="offer" value="{{ $vpm->offer }}">
                </div>
                
                <div class="form-group">        
                    <label for="Content1">Review:</label>
                    <input type="text" class="form-control" name="content1" id="Content1" value="{{ $vpm->content1 }}">
                </div>

                <div class="form-group">        
                    <label for="content2">Play Now:</label>
                    <input type="text" class="form-control" name="content2" id="content2" value="{{ $vpm->content2 }}">
                </div> 
                <input type="hidden" name="logo1" value="{{ $vpm->logo }}">
          <button type="submit" class="btn btn-primary">Update</button>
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