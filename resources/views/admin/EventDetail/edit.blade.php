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
    Edit Pramotions Eventsss
  </div>
  <div class="card-body">
  @include('alerts.alerts')
      <form method="post" action="{{ route('admin.event_detail.update', $event_detail->id ) }}" enctype="multipart/form-data">
      @csrf
              @method('PATCH') 
          <div class="form-group">        
              <label for="event_weight">Event weight:</label>
              <input type="text" class="form-control" name="event_weight" id="event_weight" value="{{ $event_detail->event_weight }}">
          </div>
          <div class="form-group">        
              <label for="country_name">Events:</label>
              <select class="form-control" name="event_id">
            @php $event = DB::table('events')->get(); @endphp
            @foreach($event as $events)
                <option value="{{ $events->id }}" {{ $event_detail->event_id == $events->id ? 'selected' : '' }}>
                    {{ $events->title }}
                </option>
            @endforeach
        </select>
          </div>
          <div class="form-group">       
              <label for="event_type">Event type:</label>
              <input type="text" class="form-control" name="event_type" id="event_type" value="{{ $event_detail->event_type }}">
          </div>

          <div class="form-group">        
              <label for="playerone_name">Playerone name:</label>
              <input type="text" class="form-control" name="playerone_name" id="playerone_name" value="{{ $event_detail->playerone_name }}">
          </div>
          <div class="form-group">        
              <label for="playerone_flag">Player one flag:</label>
              <img src="{{ asset('flag/' . $event_detail->playerone_flag) }}" alt="Player One Flag"  style="width: 100px; height: 100px;">
              <input type="file" class="form-control" name="playerone_flag" id="playerone_flag" value="{{ $event_detail->playerone_flag }}">
              <input type="hidden" class="form-control" name="playerone_flag1" id="playerone_flag1" value="{{ $event_detail->playerone_flag }}">
          </div>
          <div class="form-group">        
              <label for="playerone_odds">Playerone Odds:</label>
              <input type="text" class="form-control" name="playerone_odds" id="playerone_odds" value="{{ $event_detail->playerone_odds }}">
          </div>
          <div class="form-group">        
              <label for="playerone_points">Playerone Points:</label>
              <input type="text" class="form-control" name="playerone_points" id="playerone_points" value="{{ $event_detail->playerone_points }}">
          </div>
      
          <div class="form-group">        
              <label for="playertwo_name">Playertwo name:</label>
              <input type="text" class="form-control" name="playertwo_name" id="playertwo_name" value="{{ $event_detail->playertwo_name }}">
          </div>
          <div class="form-group">        
              <label for="playertwo_flag">Player Two flag:</label>
              <img src="{{ asset('flag/' . $event_detail->playertwo_flag) }}" alt="Player One Flag" style="width: 100px; height: 100px;">
              <input type="file" class="form-control" name="playertwo_flag" id="playertwo_flag" value="{{ $event_detail->playertwo_flag }}">
              <input type="hidden" class="form-control" name="playertwo_flag1" id="playertwo_flag1" value="{{ $event_detail->playertwo_flag }}">
          </div>
          <div class="form-group">        
              <label for="playertwo_odds">Playertwo Odds:</label>
              <input type="text" class="form-control" name="playertwo_odds" id="playertwo_odds" value="{{ $event_detail->playertwo_odds }}">
          </div>
          <div class="form-group">        
              <label for="playertwo_points">Playertwo Points:</label>
              <input type="text" class="form-control" name="playertwo_points" id="playertwo_points" value="{{ $event_detail->playertwo_points }}">
          </div>    


          <button type="submit" class="btn btn-primary">Update</button>
      </form>
  </div>
</div>
@endsection