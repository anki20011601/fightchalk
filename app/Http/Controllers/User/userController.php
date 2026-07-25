<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventDetails;
use App\Models\VpmReview;
use App\Models\SportsBooks;

class userController extends Controller
{
    public function tapeStudy() {
        return view('pages.tape_study');
    }

    public function events() {
        return view('pages.events');
    }

    public function sportsBook() {
        $sport = SportsBooks::orderBy('id','desc')->get();
        return view('pages.sportsbooks', compact('sport'));
    }

    public function vpmReview() {
        $vpm_review = VpmReview::orderBy('id','desc')->get();
        return view('pages.vpmreview', compact('vpm_review'));
    }

    public function prosPick() {
        return view('pages.prospick');
    }

    public function betTracker() {
        return view('pages.bettracker');
    }

    //   function to get events from pramotions id  
    public function getEvent(Request $request) {
        $cid = $request->post('cid');
        $event = Event::where('pramotion',$cid)->orderBy('id', 'asc')->get();
        $html = '<option value=""></option>';
        foreach($event as $list) {
            $html.='<option selected value="'.$list->id.'">'.$list->title.'</option>';
        }
        echo $html;
    }
     
    // functions to get the evenrt details table on clink of event 
    public function getEventDetail(Request $request) {
        $cid = $request->post('cid');
        $eventdetail =  EventDetails::where('event_id', $cid)->orderBy('id', 'asc')->get();
        $html = ''; // Initialize the HTML variable
        foreach($eventdetail as $list) {
            // Concatenate the HTML strings properly
            $html .= '<div class="myAccord_item">';
            $html .= '<div class="accordion-item myAccord_item_inner">';
            $html .= '<h2 class="accordion-header" id="accord_h1">';
            $html .= '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"';
            $html .= ' data-bs-target="#' . $list->id . '-accord_col1" aria-expanded="false" aria-controls="' . $list->id . '-accord_col1">';
            $html .= '<div class="acc-col-5">';
            $html .= '<div class="muibox_accord_grid">';
            $html .= '<p class="muibox_accord_title">'. $list->playerone_points .'</p>';
            $html .= '<div class="muibox_accord_content" id="p1">';
            $html .= '<img height="8" src="' . asset('flag/' . $list->playerone_flag) . '">';
            $html .= '<h6 class="subtitle1" id="p1name">' . $list->playerone_name . '</h6>';
            $html .= '<h6 class="subtitle2">'. $list->playerone_odds.'</h6>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="acc-col-2">';
            $html .= '<div class="muibox_accord_grid">';
            $html .= '<p class="muibox_accord_title">'. $list->event_type .'</p>';
            $html .= '<div class="muibox_accord_content">';
            $html .= '<h6 class="subtitle1">'. $list->event_weight .'</h6>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="acc-col-5">';
            $html .= '<div class="muibox_accord_grid">';
            $html .= '<p class="muibox_accord_title">'. $list->playertwo_points .'</p>';
            $html .= '<div class="muibox_accord_content">';
            $html .= '<img height="8" src="' . asset('flag/' . $list->playertwo_flag) . '">';
            $html .= '<h6 class="subtitle1">'. $list->playertwo_name .'</h6>';
            $html .= '<h6 class="subtitle2">'. $list->playertwo_odds .'</h6>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</button>';
            $html .= '</h2>';
            $html .= '<div id="' . $list->id . '-accord_col1" class="myAccord_itemBody accordion-collapse collapse"';
            $html .= 'aria-labelledby="accord_h1" style="">';
            $html .= '<div class="accordion-body">';
            $html .= '<div class="table-responsive accordion_body_inr">';


            $html .= '<ul class="nav nav-pills muibox_tabs" id="pills-tab" role="tablist">';
            $html .= '<li class="nav-item" role="presentation">';
            $html .= '<button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"';
            $html .= 'data-bs-target="#pills-home" type="button" role="tab"';
            $html .= 'aria-controls="pills-home" aria-selected="true">Jack Hermansson</button>';
            $html .= '</li>';
            $html .= '<li class="nav-item" role="presentation">';
            $html .= '<button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"';
            $html .= 'data-bs-target="#pills-profile" type="button" role="tab"';
            $html .= 'aria-controls="pills-profile" aria-selected="false">Joseph Pyfer</button>';
            $html .= '</li>';
            $html .= '</ul>';
            
            $html .= '<div class="muibox_allbtn">';
            $html .= '<div class="muibox_allbtn_item">';
            $html .= '<button type="button" class="outlined_primary">All</button>';
            $html .= '</div>';
            $html .= '<div class="muibox_allbtn_item">';
            $html .= '<p>TAKEDOWNS</p>';
            $html .= '<div class="muibox_allbtn_item_grp">';
            $html .= '<button type="button">OFF</button>';
            $html .= '<button type="button">DEF</button>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="muibox_allbtn_item">';
            $html .= '<p>STRIKING</p>';
            $html .= '<div class="muibox_allbtn_item_grp">';
            $html .= '<button type="button">OFF</button>';
            $html .= '<button type="button">DEF</button>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="muibox_allbtn_item">';
            $html .= '<p>GRAPPLING</p>';
            $html .= '<div class="muibox_allbtn_item_grp">';
            $html .= '<button type="button">OFF</button>';
            $html .= '<button type="button">DEF</button>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>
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
                                        </div>';

            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
        }
        echo $html; // Output the HTML
    }
    
    

}


// public function getEventDetail(Request $request) {
//     $cid = $request->post('cid');
//     $eventdetail =  EventDetails::where('event_id', $cid)->orderBy('id', 'asc')->get();
//     $html = ''; // Initialize the HTML variable
//     foreach($eventdetail as $list) {
//         // Use asset() to generate correct image URL
//         $html .= '<img height="8" src="' . asset('flag/' . $list->playerone_flag) . '">'; 
//         $html .= '<h6 class="subtitle1" id="p1name">' . $list->playerone_name . '</h6>'; // Concatenate player name
//     }
//     echo $html; // Output the HTML
// }