@extends('user.home.app')
@section('content')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<div class="main_mt_hd">
    <div class="container">
        <h4 class="mmt_h4">MMA Betting Tools > Tape Study UFC Fight Night: Dolidze vs. Imavov</h4>
        <h1 class="mmt_h1">Tape Study UFC Fight Night: Dolidze vs. Imavov</h1>
    </div>
</div>

<section class="main_tables_sec">
        <div class="container">
            <div class="tape_study_main">
                <div class="tape_study_select">
                <div class="select_control">
                    <label for="tapePromotion">Promotion</label>
                    <select name="tapepromotion" id="tapePromotion">
                        <!-- getting pramotions dropdown -->
                        @php $promotion = DB::table('promotions')->get(); @endphp 
                        @foreach($promotion as $promotions) 
                            <option value="{{ $promotions->id }}">{{ $promotions->title }}</option> <!-- Correct variable name -->
                        @endforeach
                    </select>
                </div>

                <div class="select_control">
                    <label for="tapeEvent">Event</label>
                    <select name="tapeevent" id="tapeEvent"> <!-- Correct ID attribute -->
                        <!-- getting value events based on pramotion id -->
                    </select>
                </div>
                </div>
            </div>

            <div class="accordion myAccordion muibox_accord" id="main_accordion">
               
                <!-- content from ajax     -->
                
            </div>
        </div>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function(){
        $('#tapePromotion').change(function(event){ // Pass event parameter
            event.preventDefault(); // Prevent default form submission behavior
            let cid = $(this).val();
            $.ajax({
                url: '{{ route("get.event") }}',
                type: 'post',
                data: { cid: cid, _token: '{{ csrf_token() }}' },
                success: function(result){
                    $('#tapeEvent').html(result);
                }
            });
            });
        });
</script>


<script>
    $(document).ready(function(){
        $('#tapeEvent').change(function(){
            let cid = $(this).val(); 
            $.ajax({
                url: '{{ route("get.event.detail") }}',
                type: 'post',
                data: { cid: cid, _token: '{{ csrf_token() }}' }, 
                success: function(result){
                    $('#main_accordion').html(result); // Update the dynamic content inside the ul element
                }
            });
        });
    });
</script>
@endsection