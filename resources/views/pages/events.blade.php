@extends('user.home.app')
@section('content') 

<div class="main_mt_hd">
    <div class="container">
        <h4 class="mmt_h4">Events</h4>
        <h1 class="mmt_h1">MMA Events</h1>
    </div>
</div>



<section class="main_tables_sec events_sec">

<div class="container">


<div class="main_top_tabs">
    <h3 class="tab_hdd">Promotions:</h3>
    <ul class="tab_ull">
        <li class="active"><a href="#">All</a></li>
        <li><a href="#">UFC</a></li>
        <li><a href="#">Bellator</a></li>
        <li><a href="#">PFL</a></li>
        <li><a href="#">Combate</a></li>
        <li><a href="#">One</a></li>
    </ul>
</div>
<div class="ur_tabs_div">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="eventsTabs_div">
                    <ul class="nav nav-pills mb-3 urTabs" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="upcoming_tab" data-bs-toggle="pill" data-bs-target="#upcomingTab" type="button" role="tab" aria-controls="upcomingTab" aria-selected="true">Upcoming</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="recent_tab" data-bs-toggle="pill" data-bs-target="#recentTab" type="button" role="tab" aria-controls="recentTab" aria-selected="false">Recent</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="upcomingTab" role="tabpanel" aria-labelledby="upcoming_tab" tabindex="0">
                            <div class="myTab_content">
                                <ul class="mt_cont_ul">
                                    <li class="mt_cont_li">
                                        <div class="mt_img_box">
                                            <img src="{{ asset('dist/images/sample1.jpg') }}"/>
                                        </div>
                                        <div class="mt_text_box">
                                            <div class="mt_text_top">
                                                <p><a class="mtc_a1" href="#">Lorem Ipsum is simply dummy text</a></p>
                                                <p><a class="mtc_a2" href="#">Lorem Ipsum</a></p>
                                            </div>
                                            <p class="date_and_address">
                                            <span>January 28, 2024</span>
                                                Ariake Arena<br>
                                                Tokyo, Japan  
                                            </p>
                                            <div class="mt_btn_div">
                                                <ul class="mt_btn_ul">
                                                    <li><button class="mt_btn">Info</button></li>
                                                    <li><button class="mt_btn">Odds</button></li>
                                                    <li><button class="mt_btn">Fights</button></li>
                                                    <li><button class="mt_btn">News</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mt_cont_li">
                                        <div class="mt_img_box">
                                            <img src="{{ asset('dist/images/sample2.jpg') }}"/>
                                        </div>
                                        <div class="mt_text_box">
                                            <div class="mt_text_top">
                                                <p><a class="mtc_a1" href="#">Lorem Ipsum is simply dummy text</a></p>
                                                <p><a class="mtc_a2" href="#">Lorem Ipsum</a></p>
                                            </div>
                                            <p class="date_and_address">
                                            <span>January 28, 2024</span>
                                                Ariake Arena<br>
                                                Tokyo, Japan  
                                            </p>
                                            <div class="mt_btn_div">
                                                <ul class="mt_btn_ul">
                                                    <li><button class="mt_btn">Info</button></li>
                                                    <li><button class="mt_btn">Odds</button></li>
                                                    <li><button class="mt_btn">Fights</button></li>
                                                    <li><button class="mt_btn">News</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mt_cont_li">
                                        <div class="mt_img_box">
                                            <img src="{{ asset('dist/images/sample1.jpg') }}"/>
                                        </div>
                                        <div class="mt_text_box">
                                            <div class="mt_text_top">
                                                <p><a class="mtc_a1" href="#">Lorem Ipsum is simply dummy text</a></p>
                                                <p><a class="mtc_a2" href="#">Lorem Ipsum</a></p>
                                            </div>
                                            <p class="date_and_address">
                                            <span>January 28, 2024</span>
                                                Ariake Arena<br>
                                                Tokyo, Japan  
                                            </p>
                                            <div class="mt_btn_div">
                                                <ul class="mt_btn_ul">
                                                    <li><button class="mt_btn">Info</button></li>
                                                    <li><button class="mt_btn">Odds</button></li>
                                                    <li><button class="mt_btn">Fights</button></li>
                                                    <li><button class="mt_btn">News</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="recentTab" role="tabpanel" aria-labelledby="recent_tab" tabindex="0">
                            <div class="myTab_content">
                                <ul class="mt_cont_ul">
                                    <li class="mt_cont_li">
                                        <div class="mt_img_box">
                                            <img src="{{ asset('dist/images/sample2.jpg') }}"/>
                                        </div>
                                        <div class="mt_text_box">
                                            <div class="mt_text_top">
                                                <p><a class="mtc_a1" href="#">Lorem Ipsum is simply dummy text</a></p>
                                                <p><a class="mtc_a2" href="#">Lorem Ipsum</a></p>
                                            </div>
                                            <p class="date_and_address">
                                            <span>January 28, 2024</span>
                                                Ariake Arena<br>
                                                Tokyo, Japan  
                                            </p>
                                            <div class="mt_btn_div">
                                                <ul class="mt_btn_ul">
                                                    <li><button class="mt_btn">Info</button></li>
                                                    <li><button class="mt_btn">Odds</button></li>
                                                    <li><button class="mt_btn">Fights</button></li>
                                                    <li><button class="mt_btn">News</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mt_cont_li">
                                        <div class="mt_img_box">
                                            <img src="{{ asset('dist/images/sample2.jpg') }}"/>
                                        </div>
                                        <div class="mt_text_box">
                                            <div class="mt_text_top">
                                                <p><a class="mtc_a1" href="#">Lorem Ipsum is simply dummy text</a></p>
                                                <p><a class="mtc_a2" href="#">Lorem Ipsum</a></p>
                                            </div>
                                            <p class="date_and_address">
                                            <span>January 28, 2024</span>
                                                Ariake Arena<br>
                                                Tokyo, Japan  
                                            </p>
                                            <div class="mt_btn_div">
                                                <ul class="mt_btn_ul">
                                                    <li><button class="mt_btn">Info</button></li>
                                                    <li><button class="mt_btn">Odds</button></li>
                                                    <li><button class="mt_btn">Fights</button></li>
                                                    <li><button class="mt_btn">News</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mt_cont_li">
                                        <div class="mt_img_box">
                                            <img src="{{ asset('dist/images/sample1.jpg') }}"/>
                                        </div>
                                        <div class="mt_text_box">
                                            <div class="mt_text_top">
                                                <p><a class="mtc_a1" href="#">Lorem Ipsum is simply dummy text</a></p>
                                                <p><a class="mtc_a2" href="#">Lorem Ipsum</a></p>
                                            </div>
                                            <p class="date_and_address">
                                            <span>January 28, 2024</span>
                                                Ariake Arena<br>
                                                Tokyo, Japan  
                                            </p>
                                            <div class="mt_btn_div">
                                                <ul class="mt_btn_ul">
                                                    <li><button class="mt_btn">Info</button></li>
                                                    <li><button class="mt_btn">Odds</button></li>
                                                    <li><button class="mt_btn">Fights</button></li>
                                                    <li><button class="mt_btn">News</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="eventsSides_div">
                    <h3>Lorem Ipsum is simply dummy text</h3>
                    <ul class="eventsSides_ul">
                        <li class="eventsSides_li">
                            <div class="es_li_div1">
                                <img src="{{ asset('dist/images/bovada-icon.png') }}"/>
                                <div class="es_li_div2">
                                    <p><a href="#">Bovada</a></p>
                                    <p>50% Sign Up Bonus (Up to $250)</p>
                                </div>
                            </div>
                            <div class="es_li_div3">
                                <button class="betNow_btn">Bet Now</button>
                            </div>
                        </li>
                        <li class="eventsSides_li">
                            <div class="es_li_div1">
                                <img src="{{ asset('dist/images/bet-online-icon.png') }}"/>
                                <div class="es_li_div2">
                                    <p><a href="#">BetOnline</a></p>
                                    <p>50% Sign Up Bonus (Up to $250)</p>
                                </div>
                            </div>
                            <div class="es_li_div3">
                                <button class="betNow_btn">Bet Now</button>
                            </div>
                        </li>
                        <li class="eventsSides_li">
                            <div class="es_li_div1">
                                <img src="{{ asset('dist/images/bovada-icon.png') }}"/>
                                <div class="es_li_div2">
                                    <p><a href="#">Bovada</a></p>
                                    <p>50% Sign Up Bonus (Up to $250)</p>
                                </div>
                            </div>
                            <div class="es_li_div3">
                                <button class="betNow_btn">Bet Now</button>
                            </div>
                        </li>
                        <li class="eventsSides_li">
                            <div class="es_li_div1">
                                <img src="{{ asset('dist/images/bet-online-icon.png') }}"/>
                                <div class="es_li_div2">
                                    <p><a href="#">BetOnline</a></p>
                                    <p>50% Sign Up Bonus (Up to $250)</p>
                                </div>
                            </div>
                            <div class="es_li_div3">
                                <button class="betNow_btn">Bet Now</button>
                            </div>
                        </li>
                        <li class="eventsSides_li">
                            <div class="es_li_div1">
                                <img src="{{ asset('dist/images/bovada-icon.png') }}"/>
                                <div class="es_li_div2">
                                    <p><a href="#">Bovada</a></p>
                                    <p>50% Sign Up Bonus (Up to $250)</p>
                                </div>
                            </div>
                            <div class="es_li_div3">
                                <button class="betNow_btn">Bet Now</button>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
</div>
</div>
</section>
 

@endsection