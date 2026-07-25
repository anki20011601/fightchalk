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
    Create Pramotions Event
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.event_detail.store') }}" enctype="multipart/form-data">
        @csrf
        @method('POST')
          <div class="form-group">        
              <label for="event_weight">Event weight:</label>
              <input type="text" class="form-control" name="event_weight" id="event_weight">
          </div>
          <div class="form-group">        
              <label for="country_name">Event:</label>
              <select class="form-control" name="event_id">
                @php $event = DB::table('events')->get(); @endphp
                  @foreach($event as $events)
                      <option value="{{ $events->id }}">{{ $events->title }}</option>
                  @endforeach
              </select>
          </div>
          <div class="form-group">       
              <label for="event_type">Event type:</label>
              <input type="text" class="form-control" name="event_type" id="event_type">
          </div>

          <div class="form-group">        
              <label for="playerone_name">Playerone name:</label>
              <input type="text" class="form-control" name="playerone_name" id="playerone_name">
          </div>
          <div class="form-group">        
              <label for="playerone_flag">Player one flag:</label>
              <input type="file" class="form-control" name="playerone_flag" id="playerone_flag">
          </div>
          <div class="form-group">        
              <label for="playerone_odds">Playerone Odds:</label>
              <input type="text" class="form-control" name="playerone_odds" id="playerone_odds">
          </div>
          <div class="form-group">        
              <label for="playerone_points">Playerone Points:</label>
              <input type="text" class="form-control" name="playerone_points" id="playerone_points">
          </div>
      
          <div class="form-group">        
              <label for="playertwo_name">Playertwo name:</label>
              <input type="text" class="form-control" name="playertwo_name" id="playertwo_name">
          </div>
          <div class="form-group">        
              <label for="playertwo_flag">Player one flag:</label>
              <input type="file" class="form-control" name="playertwo_flag" id="playertwo_flag">
          </div>
          <div class="form-group">        
              <label for="playertwo_odds">Playertwo Odds:</label>
              <input type="text" class="form-control" name="playertwo_odds" id="playertwo_odds">
          </div>
          <div class="form-group">        
              <label for="playertwo_points">Playertwo Points:</label>
              <input type="text" class="form-control" name="playertwo_points" id="playertwo_points">
          </div>    

          <button type="submit" class="btn btn-primary">Submit</button>
      </form>
  </div>
</div>
@endsection