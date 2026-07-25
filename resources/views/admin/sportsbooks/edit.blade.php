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
      <form method="post" action="{{ route('admin.sportsbooks.update', $sport->id ) }}" enctype="multipart/form-data">
      @csrf
              @method('PATCH') 
                <div class="form-group">
                    <label for="logo">Logo</label>
                    <img src="{{ asset('flag/' . $sport->logo) }}" alt="Player One Flag"  style="width: 100px; height: 100px;">
                    <input type="file" class="form-control" name="logo" id="logo">
                </div>
                
                <div class="form-group">        
                    <label for="title">Title:</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ $sport->title }}">
                </div>
            
                <div class="form-group">        
                    <label for="description">Description:</label>
                    <textarea name="description" id="description" class="form-control text-editor" rows="5"
											>{{ $sport->description }}</textarea>
                  </div>
                
                <div class="form-group">        
                    <label for="offer">Offer:</label>
                    <input type="text" class="form-control" name="offer" id="offer" value="{{ $sport->offer }}">
                </div>
                
                <div class="form-group">        
                    <label for="review">Review:</label>
                    <input type="text" class="form-control" name="review" id="review" value="{{ $sport->review }}">
                </div>

                <div class="form-group">        
                    <label for="play_now">Play Now:</label>
                    <input type="text" class="form-control" name="play_now" id="play_now" value="{{ $sport->play_now }}">
                </div> 
                <input type="hidden" name="logo1" value="{{ $sport->logo }}">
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