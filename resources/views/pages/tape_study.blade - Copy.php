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
                        @php $promotion = DB::table('promotions')->get(); @endphp 
                        @foreach($promotion as $promotions) 
                            <option value="{{ $promotions->id }}">{{ $promotions->title }}</option> <!-- Correct variable name -->
                        @endforeach
                    </select>
                </div>

                <div class="select_control">
                    <label for="tapeEvent">Event</label>
                    <select name="tapeevent" id="tapeEvent"> <!-- Correct ID attribute -->
                        <option value="">Event</option> <!-- Correct typo -->
                    </select>
                </div>
                </div>
            </div>

            <div class="accordion myAccordion muibox_accord" id="main_accordion">
                {{-- @php $eventdetail = DB::table('event_details')->where('event_id', $def)->get(); @endphp
                @foreach( $eventdetail as $eventdetails )             --}}
                    <div class="myAccord_item">
                        <div class="accordion-item myAccord_item_inner">
                            <h2 class="accordion-header" id="accord_h1">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#accord_col1" aria-expanded="false" aria-controls="accord_col1">
                                    <div class="acc-col-5">
                                        <div class="muibox_accord_grid">
                                            <p class="muibox_accord_title">23-8-0</p>
                                            <div class="muibox_accord_content">
                                                <img height="8"
                                                    src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1100 800'%3E %3Crect width='1100' height='800' fill='%23ef2b2d'/%3E %3Crect width='200' height='800' x='300' fill='%23fff'/%3E %3Crect width='1100' height='200' y='300' fill='%23fff'/%3E %3Crect width='100' height='800' x='350' fill='%23002868'/%3E %3Crect width='1100' height='100' y='350' fill='%23002868'/%3E %3C/svg%3E">
                                                <h6 class="subtitle1">Jack Hermansson</h6>
                                                <h6 class="subtitle2">
                                                    +175</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="acc-col-2">
                                        <div class="muibox_accord_grid">
                                            <p class="muibox_accord_title">Main Event</p>
                                            <div class="muibox_accord_content">
                                                <h6 class="subtitle1">185</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="acc-col-5">
                                        <div class="muibox_accord_grid">
                                            <p class="muibox_accord_title">23-8-0</p>
                                            <div class="muibox_accord_content">
                                                <img height="8"
                                                    src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1100 800'%3E %3Crect width='1100' height='800' fill='%23ef2b2d'/%3E %3Crect width='200' height='800' x='300' fill='%23fff'/%3E %3Crect width='1100' height='200' y='300' fill='%23fff'/%3E %3Crect width='100' height='800' x='350' fill='%23002868'/%3E %3Crect width='1100' height='100' y='350' fill='%23002868'/%3E %3C/svg%3E">
                                                <h6 class="subtitle1">Jack Hermansson</h6>
                                                <h6 class="subtitle2">+175</h6>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="accord_col1" class="myAccord_itemBody accordion-collapse collapse"
                                aria-labelledby="accord_h1" style="">
                                <div class="accordion-body">
                                    <div class="table-responsive accordion_body_inr">
                                        <ul class="nav nav-pills muibox_tabs" id="pills-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                                    data-bs-target="#pills-home" type="button" role="tab"
                                                    aria-controls="pills-home" aria-selected="true">Jack Hermansson</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                                    data-bs-target="#pills-profile" type="button" role="tab"
                                                    aria-controls="pills-profile" aria-selected="false">Joseph
                                                    Pyfer</button>
                                            </li>
                                        </ul>
                                        <div class="muibox_allbtn">
                                            <div class="muibox_allbtn_item">
                                                <button type="button" class="outlined_primary">All</button>
                                            </div>
                                            <div class="muibox_allbtn_item">
                                                <p>TAKEDOWNS</p>
                                                <div class="muibox_allbtn_item_grp">
                                                    <button type="button">OFF</button>
                                                    <button type="button">DEF</button>
                                                </div>
                                            </div>
                                            <div class="muibox_allbtn_item">
                                                <p>STRIKING</p>
                                                <div class="muibox_allbtn_item_grp">
                                                    <button type="button">OFF</button>
                                                    <button type="button">DEF</button>
                                                </div>
                                            </div>
                                            <div class="muibox_allbtn_item">
                                                <p>GRAPPLING</p>
                                                <div class="muibox_allbtn_item_grp">
                                                    <button type="button">OFF</button>
                                                    <button type="button">DEF</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                                aria-labelledby="pills-home-tab" tabindex="0">
                                                <div class="table-responsive">
                                                    <table width="100%" class="muibox_tbl_design">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Event</th>
                                                                <th>Weight</th>
                                                                <th>Odds</th>
                                                                <th>Opponent</th>
                                                                <th>Opp. Odds</th>
                                                                <th>Result</th>
                                                                <th>Method</th>
                                                                <th>Round</th>
                                                                <th>Time</th>
                                                                <th>Video Link</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_gray">U</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_gray"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td>+270</td>
                                                                <td>Joseph Pyfer</td>
                                                                <td>-330</td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td>Submission (Guillotine Choke)</td>
                                                                <td>1</td>
                                                                <td>1:13</td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_green">W</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_green">W</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                                aria-labelledby="pills-profile-tab" tabindex="0">
                                                <div class="table-responsive">
                                                    <table width="100%" class="muibox_tbl_design">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Event</th>
                                                                <th>Weight</th>
                                                                <th>Odds</th>
                                                                <th>Opponent</th>
                                                                <th>Opp. Odds</th>
                                                                <th>Result</th>
                                                                <th>Method</th>
                                                                <th>Round</th>
                                                                <th>Time</th>
                                                                <th>Video Link</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_gray">U</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_gray"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td>+270</td>
                                                                <td>Joseph Pyfer</td>
                                                                <td>-330</td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td>Submission (Guillotine Choke)</td>
                                                                <td>1</td>
                                                                <td>1:13</td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_green">W</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>

                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_green">W</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2024-02-10</td>
                                                                <td>UFC Fight Night 236: Hermansson vs. Pyfer</td>
                                                                <td>185</td>
                                                                <td></td>
                                                                <td>Joseph Pyfer</td>
                                                                <td></td>
                                                                <td><div class="tbl_r_btn bg_red">L</div></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td><div class="tbl_p_btn clr_red"><svg class="MuiSvgIcon-root MuiSvgIcon-colorDisabled" focusable="false" viewBox="0 0 24 24" aria-hidden="true" width="15"><path d="M10 16.5l6-4.5-6-4.5v9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"></path></svg></div></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                {{-- @endforeach --}}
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
                    $('#tapeEvent').html(result); 
                }
            });
        });
    });
</script>
@endsection