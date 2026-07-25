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

    <!-- <div class="main_mt_hd">

        <h4 class="mmt_h4">Odds</h4>

        <h1 class="mmt_h1">MMA Betting Odds</h1>

    </div> -->
    
   
    <div class="row">
        @foreach($vpm_review as $vpms)
        <div class="col-12 col-lg-6">
            <div class="longCard_col">
                <div class="lc_div lc_img">
                    <a href="#">
                        <img src="{{ asset('flag/'.$vpms->logo) }}" style="height:100px; width:100px;">
                    </a>
                </div>
                <div class="lc_div lc_list">
                    <h3><a href="#">{{ $vpms->title }}</a></h3>
                    <ul>
                        <!-- <li><i class="fa-solid fa-hand-point-right"></i> Lorem Ipsum is dummy text</li>
                        <li><i class="fa-solid fa-hand-point-right"></i> Lorem Ipsum is dummy text</li>
                        <li><i class="fa-solid fa-hand-point-right"></i> Lorem Ipsum is dummy text</li> -->
                        {!! $vpms->description !!}
                    </ul>
                </div>

                <div class="lc_div lc_btnDiv">
                    <p>{{ $vpms->offer }}</p>
                    <button class="lc_btn lcBtn_1">{{ $vpms->content1 }}</button>
                    <button class="lc_btn lcBtn_2">{{ $vpms->content2 }}</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>


@endsection