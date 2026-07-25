@extends('user.home.app')
@section('content') 
<div class="main_mt_hd">
    <div class="container">
        <h4 class="mmt_h4">Sportsbooks</h4>
        <h1 class="mmt_h1">Best MMA Betting Sportsbooks</h1>
    </div>
</div>

<section class="main_tables_sec sportsbooks_sec">
<div class="container">

<div class="row">
    @foreach($sport as $sports)
        <div class="col-12 col-lg-6">
            <div class="longCard_col">
                <div class="lc_div lc_img">
                    <a href="#">
                       <img src="{{ asset('flag/'.$sports->logo) }}" style="height:100px; width:100px;">
                    </a>
                </div>

                <div class="lc_div lc_list">
                    <h3><a href="#">{{ $sports->title }}</a></h3>
                    <ul>
                        <!-- <li><i class="fa-solid fa-hand-point-right"></i> Lorem Ipsum is dummy text</li>
                        <li><i class="fa-solid fa-hand-point-right"></i> Lorem Ipsum is dummy text</li>
                        <li><i class="fa-solid fa-hand-point-right"></i> Lorem Ipsum is dummy text</li> -->
                        {!! $sports->description !!}
                    </ul>
                </div>

                <div class="lc_div lc_btnDiv">
                    <p>{{ $sports->offer }}</p>
                    <button class="lc_btn lcBtn_1">{{ $sports->review }}</button>
                    <button class="lc_btn lcBtn_2">{{ $sports->play_now }}</button>
                </div>
            </div>
        </div>
    @endforeach    

        
</div>
</div>
</section>
@endsection