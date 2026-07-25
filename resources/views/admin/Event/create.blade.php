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
    Create Promotions Event
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.event.store') }}">
        @csrf
        @method('POST')
          <div class="form-group">        
              <label for="country_name">Title:</label>
              <input type="text" class="form-control" name="title"/>
          </div>
          <div class="form-group">        
              <label for="country_name">Pramotion:</label>
              <select class="form-control" name="pramotion">
                @php $pramotion = DB::table('promotions')->get(); @endphp
                  @foreach($pramotion as $pramotions)
                      <option value="{{ $pramotions->id }}">{{ $pramotions->title }}</option>
                  @endforeach
              </select>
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