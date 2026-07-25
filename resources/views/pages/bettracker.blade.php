@extends('user.home.app')

@section('content') 

<div class="main_mt_hd">
    <div class="container">
        <h4 class="mmt_h4">MMA Betting Tools > Bet Tracker > Bankrolls</h4>
        <h1 class="mmt_h1">Bankrolls</h1>
    </div>
</div>

<section class="main_tables_sec">
    <div class="container">
        <div class="track_your_bets">
            <div class="tyb_top_cont">
                <h2>Track your bets with ease with out Bet Tracker. Setup multiple bankrolls to test your strategies. Find out where you are winning and losing.</h2>
                <a href="#" class="btn_design">Sign Up Today</a>
            </div>
            <div class="tyb_top_img">
                <img src="{{ ('dist/images/bet-tracker-1.png') }}" alt="Bet Tracker">
            </div>
            <div class="tyb_ufc_table">
                <img src="{{ ('dist/images/bet-tracker-2.png') }}" alt="Bet Tracker">
            </div>
        </div>
    </div>
</section>

@endsection