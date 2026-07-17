@extends('admin.layouts.layout')
@section('title', 'Incident Fishbone Anlaysis')
@section('pageurl', admin_url('incident/fishbone'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }
        /* span#useeafterfix\[\]-error {
                    padding: 86px;
                } */
        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }
        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }
        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
        }
        .fa {
            color: #fff !important;
            font-size: 13px;
        }
        .error {
            color: red;
        }
    </style>
    @push('style')
        <style>
            .require::after {
                content: ' *';
                color: red;
            }
        </style>
        <style>
            text {
                font-size: 16px;
                font-family: Helvetica, Arial, sans-serif;
            }
            foreignObject textarea {
                font-size: 14px !important;
                line-height: 1.4;
                padding: 6px;
            }
        </style>
    @endpush
    <div class="main-content app-content">
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('incident.incident') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('incident.fishbone_analysis') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('incident.fishbone_analysis') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('incident/investigation/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="fishboneform" novalidate method="POST"
                                    action="{{ admin_url('incident/fishbone/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="fishboan" style="display: block;">
                                        <div class="card1">
                                            <div id="section_3" class="collapse multi-collapse show"
                                                data-parent="#accordion">
                                                <div class="card-body">
                                                    <div class="row WitnessInfo">
                                                        {{-- <input type="hidden" name="fishboan_id" id="fishboan_id" value="<?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['fishboan_id'] : '0'; ?> ">
                                                        <input type="hidden" name="incident_id" id="incident_id" value="<?php echo isset($detail['incident_data']) ? $detail['incident_data']['incident_id'] : '0'; ?> ">
                                                        <input type="hidden" name="incident_type" id="incident_type" value="<?php echo isset($detail['incident_data']) ? $detail['incident_data']['incident_category'] : '0'; ?> ">
                                                        <input type="hidden" name="incident_investigation_id" id="incident_investigation_id" value="<?php echo isset($detail['investigation_data']) ? $detail['investigation_data']['incident_investigation_id'] : '0'; ?> "> --}}
                                                        <input type="hidden" name="current_tab_id" id="current_tab_id"
                                                            value="3">
                                                        <input type="hidden" name="rca_analysis" id="rca_analysis"
                                                            value="F">
                                                        {{-- <svg width="400" height="500" viewBox="0 0 1011 681" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-top: 20px;margin-bottom: 20px;"> --}}
                                                        <svg width="100%" height="100%" viewBox="-450 0 1900 700"
                                                            preserveAspectRatio="xMidYMid meet"
                                                            xmlns="http://www.w3.org/2000/svg" style="display:block;">
                                                            <style>
                                                                <![CDATA[
                                                                text {
                                                                    font-size: 18px;
                                                                    font-family: Helvetica, Arial, sans-serif;
                                                                }
                                                                foreignObject textarea {
                                                                    font-size: 25px !important;
                                                                    line-height: 1.5;
                                                                    padding: 8px;
                                                                    box-sizing: border-box;
                                                                }
                                                                ]]>
                                                            </style>
                                                            <line x1="421.407" y1="36.4811" x2="534.312"
                                                                y2="342.694" stroke="#ef4343" stroke-width="6" />
                                                            <line x1="-300" y1="340.5" x2="1190"
                                                                y2="340.5" stroke="black" stroke-width="7"
                                                                marker-end="url(#arrow)" />
                                                            <image x="1250" y="280" width="155" height="120"
                                                                preserveAspectRatio="none"
                                                                xlink:href="{{ asset('assets/images/fishbone/pentagon.png') }}">
                                                            </image>
                                                            {{-- <polygon points="100 100, 600 100, 900 900" /> --}}
                                                            <text x="1262" y="350" font-family="Helvetica" font-size="15"
                                                                fill="black" font-weight="bold">{{ __('incident.head') }}
                                                                <?php
                                                                //  echo $incident_category;
                                                                ?>
                                                            </text>
                                                            <image x="-400" y="280" width="132" height="120"
                                                                preserveAspectRatio="none"
                                                                xlink:href="{{ asset('assets/images/fishbone/tail.png') }}" />
                                                            {{-- <polygon points="100 100, 900 100, 900 900" /> --}}
                                                            <line x1="-200" y1="36.4811" x2="-20"
                                                                y2="342.486" stroke="#ef4343" stroke-width="6" />
                                                            <rect x="-260" y="1" width="115" height="35"
                                                                rx="3" fill="yellow" stroke="#488BD9"
                                                                stroke-width="3" />
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="200"
                                                                height="200" viewBox="0 0 200 200">
                                                                <line x1="30" y1="100" x2="88"
                                                                    y2="100" stroke="black" stroke-width="2"
                                                                    marker-end="url(#arrow)"></line>
                                                            </svg>
                                                            <text x="-235" y="25" font-family="Helvetica" font-size="16"
                                                                fill="black" font-weight="bold">{{ __('incident.people') }}</text>
                                                            <foreignObject x="-390" y="40" width="190" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea placeholder="People" name="fishboan[people1]"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 25px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people1'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-198" y1="70" x2="-198"
                                                                y2="70" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-375" y="115" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people2]" placeholder="People"
                                                                        style="height: 60px;width:100%;background: yellow;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people2'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-175" y1="145" x2="-158"
                                                                y2="145" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-325" y="190" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people3]" placeholder="People"
                                                                        style="height: 60px;width:100%;background: yellow;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people3'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-126" y1="220" x2="-112"
                                                                y2="220" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-275" y="265" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people4]" placeholder="People"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people4'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-75" y1="295" x2="-68"
                                                                y2="295" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-100" y="5" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people5]" placeholder="People"
                                                                        style="height: 60px;width:100%;background: yellow;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people5'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-130" y1="30" x2="-100"
                                                                y2="30" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="-80" y="85" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people6]" placeholder="People"
                                                                        style="height: 60px;width:100%;background: yellow;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people6'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-135" y1="115" x2="-80"
                                                                y2="115" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="-60" y="165" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people7]" placeholder="People"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people7'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-88" y1="195" x2="-60"
                                                                y2="195" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="-30" y="250" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[people8]" placeholder="People"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['people8'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-45" y1="270" x2="-30"
                                                                y2="270" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <rect x="367" y="1" width="115" height="35"
                                                                rx="3" fill="yellow" stroke="#488BD9"
                                                                stroke-width="3" />
                                                            <text x="383" y="25" font-family="Helvetica" font-size="26"
                                                                fill="black" font-weight="bold">{{ __('incident.procedure') }}</text>
                                                            <foreignObject x="137" y="5" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure1]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure1'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="338" y1="44" x2="405"
                                                                y2="44" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="160" y="82" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure2]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;background: #47f847;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure2'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="360" y1="115" x2="430"
                                                                y2="115" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="185" y="165" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure3]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure3'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="385" y1="195" x2="460"
                                                                y2="195" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="200" y="252" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure4]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;background: #47f847;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure4'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="400" y1="280" x2="490"
                                                                y2="280" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="530" y="4" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure5]" placeholder="Procedure"
                                                                        style="height: 60px;background: #47f847;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure5'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="445" y1="48" x2="530"
                                                                y2="48" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="550" y="85" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure6]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure6'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="470" y1="115" x2="550"
                                                                y2="115" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="570" y="165" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure7]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure7'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="495" y1="195" x2="570"
                                                                y2="195" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="590" y="250" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[procedure8]" placeholder="Procedure"
                                                                        style="height: 60px;width:100%;background: #47f847;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['procedure8'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="530" y1="280" x2="590"
                                                                y2="280" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <line x1="-200" y1="646.462" x2="-20"
                                                                y2="339.765" stroke="#ef4343" stroke-width="6" />
                                                            <line x1="420.592" y1="646.481" x2="533.365"
                                                                y2="340.366" stroke="#ef4343" stroke-width="6" />
                                                            <line x1="1000" y1="647.493" x2="1150"
                                                                y2="339.3" stroke="#ef4343" stroke-width="6" />
                                                            <line x1="1000" y1="20.4836" x2="1150"
                                                                y2="342.03" stroke="#ef4343" stroke-width="6" />
                                                            <rect x="980" y="1" width="115" height="35"
                                                                rx="3" fill="yellow" stroke="#488BD9"
                                                                stroke-width="3" />
                                                            <text x="1005" y="25" font-family="Helvetica" font-size="16"
                                                                fill="black" font-weight="bold">{{ __('incident.machine') }}</text>
                                                            <foreignObject x="775" y="5" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine1]" placeholder="Machine"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine1'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="975" y1="45" x2="990"
                                                                y2="45" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="795" y="85" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine2]" placeholder="Machine"
                                                                        style="height: 60px;background: #8295f0;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine2'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="995" y1="115" x2="1025"
                                                                y2="115" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="810" y="165" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine3]" placeholder="Machine"
                                                                        style="height: 60px;width:100%;background: #8295f0;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine3'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1010" y1="195" x2="1060"
                                                                y2="195" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="830" y="250" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine4]" placeholder="Machine"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine4'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1030" y1="280" x2="1100"
                                                                y2="280" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="1100" y="5" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine5]" placeholder="Machine"
                                                                        style="height: 60px;background: #8295f0;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine5'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1030" y1="45" x2="1100"
                                                                y2="45" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="1110" y="80" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine6]" placeholder="Machine"
                                                                        style="height: 60px;background: #8295f0;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine6'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1060" y1="110" x2="1110"
                                                                y2="110" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="1120" y="155" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine7]" placeholder="Machine"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine7'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1095" y1="185" x2="1120"
                                                                y2="185" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="1130" y="225" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[machine8]" placeholder="Machine"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['machine8'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1128" y1="255" x2="1130"
                                                                y2="255" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <rect x="-260" y="645" width="128" height="35"
                                                                rx="3" fill="yellow" stroke="#488BD9"
                                                                stroke-width="3" />
                                                            <text x="-253" y="670" font-family="Helvetica" font-size="16"
                                                                fill="black" font-weight="bold">{{ __('incident.environment') }}</text>
                                                            <foreignObject x="-272" y="353" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment1]" placeholder="Environment"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment1'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-74" y1="380" x2="-65"
                                                                y2="380" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-340" y="425" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment2]" placeholder="Environment"
                                                                        style="height: 60px;background: #E0F7FA;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment2'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-140" y1="460" x2="-110"
                                                                y2="460" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-370" y="500" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment3]" placeholder="Environment"
                                                                        style="height: 60px;background: #E0F7FA;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment3'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-172" y1="535" x2="-155"
                                                                y2="535" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-390" y="580" width="190" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment4]" placeholder="Environment"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment4'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-200" y1="610" x2="-198"
                                                                y2="610" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="-20" y="353" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment5]" placeholder="Environment"
                                                                        style="height: 60px;width:100%;background: #E0F7FA;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment5'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-28" y1="380" x2="-20"
                                                                y2="380" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="-60" y="425" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment6]" placeholder="Environment"
                                                                        style="height: 60px;width:100%;background: #E0F7FA;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment6'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-70" y1="455" x2="-60"
                                                                y2="455" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="-100" y="500" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment7]" placeholder="Environment"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment7'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-112" y1="530" x2="-100"
                                                                y2="530" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="-140" y="580" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[environment8]" placeholder="Environment"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['environment8'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="-160" y1="610" x2="-140"
                                                                y2="610" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <rect x="367" y="645" width="115" height="35"
                                                                rx="3" fill="yellow" stroke="#488BD9"
                                                                stroke-width="3" />
                                                            <text x="390" y="670" font-family="Helvetica" font-size="16"
                                                                fill="black" font-weight="bold">{{ __('incident.material') }}</text>
                                                            <foreignObject x="215" y="353" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material1]" placeholder="Material"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material1'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="415" y1="385" x2="498"
                                                                y2="385" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="190" y="430" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material2]" placeholder="Material"
                                                                        style="height: 60px;background: #e977d0;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material2'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="390" y1="460" x2="470"
                                                                y2="460" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="162" y="503" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material3]" placeholder="Material"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material3'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="362" y1="530" x2="445"
                                                                y2="530" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="140" y="580" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material4]" placeholder="Material"
                                                                        style="height: 60px;background: #e977d0;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material4'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="340" y1="610" x2="415"
                                                                y2="610" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="590" y="355" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material5]" placeholder="Material"
                                                                        style="height: 60px;width:100%;background: #e977d0;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material5'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="535" y1="385" x2="590"
                                                                y2="385" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="570" y="430" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material6]" placeholder="Material"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material6'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="508" y1="460" x2="570"
                                                                y2="460" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="550" y="505" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material7]" placeholder="Material"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material7'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="480" y1="535" x2="550"
                                                                y2="535" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="530" y="580" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[material8]" placeholder="Material"
                                                                        style="height: 60px;width:100%;background: #e977d0;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['material8'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="453" y1="610" x2="530"
                                                                y2="610" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <rect x="950" y="645" width="115" height="35"
                                                                rx="3" fill="yellow" stroke="#488BD9"
                                                                stroke-width="3" />
                                                            <text x="980" y="670" font-family="Helvetica" font-size="16"
                                                                fill="black" font-weight="bold">{{ __('incident.method') }}</text>
                                                            <foreignObject x="830" y="355" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method1]" placeholder="Method"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method1'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1030" y1="385" x2="1110"
                                                                y2="385" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="810" y="430" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method2]" placeholder="Method"
                                                                        style="height: 60px;width:100%;background: #ed885c;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method2'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1010" y1="460" x2="1070"
                                                                y2="460" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="790" y="505" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method3]" placeholder="Method"
                                                                        style="height: 60px;width:100%;background: #ed885c;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method3'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="990" y1="535" x2="1035"
                                                                y2="535" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="770" y="580" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method4]" placeholder="Method" style="height: 60px;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method4'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="970" y1="610" x2="1000"
                                                                y2="610" stroke="black" stroke-width="2"
                                                                marker-end="url(#arrow)"></line>
                                                            <foreignObject x="1140" y="405" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method5]" placeholder="Method"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method5'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1120" y1="440" x2="1140"
                                                                y2="440" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="1130" y="475" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method6]" placeholder="Method"
                                                                        style="height: 60px;width:100%;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method6'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1088" y1="505" x2="1130"
                                                                y2="505" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="1120" y="545" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method7]" placeholder="Method"
                                                                        style="height: 60px;width:100%;background: #ed885c;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method7'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1055" y1="575" x2="1120"
                                                                y2="575" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <foreignObject x="1110" y="615" width="200" height="200"
                                                                rx="5" fill="white" stroke-width="7">
                                                                <div xmlns="http://www.w3.org/1999/xhtml">
                                                                    <textarea name="fishboan[method8]" placeholder="Method"
                                                                        style="height: 60px;width:100%;background: #ed885c;border-color: black;font-size: 15px;"><?php echo isset($detail['fishboan_data']) ? $detail['fishboan_data']['method8'] : ''; ?></textarea>
                                                                </div>
                                                            </foreignObject>
                                                            <line x1="1025" y1="635" x2="1110"
                                                                y2="635" stroke="black" stroke-width="2"
                                                                marker-start="url(#leftArrow)"></line>
                                                            <defs>
                                                                <marker id="arrow" markerWidth="10" markerHeight="10"
                                                                    refX="0" refY="3" orient="auto"
                                                                    markerUnits="strokeWidth">
                                                                    <path d="M0,0 L0,6 L9,3 z" fill="black"></path>
                                                                </marker>
                                                            </defs>
                                                            <defs>
                                                                <marker id="leftArrow" markerWidth="8" markerHeight="8"
                                                                    refX="8" refY="4" orient="auto">
                                                                    <path d="M8,0 L8,8 L0,4 Z" fill="#000" />
                                                                </marker>
                                                            </defs>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="row card-bottom d-flex">
                                <div class="col-12 mt-2 mb-3 text-center">
                                    <hr>
                                    <input type="hidden" name="action_type" id="action_type" value="1">
                                    <x-button-submit></x-button-submit>
                                    <x-button-cancel
                                        href="{{ admin_url('incident/investigation/list') }}"></x-button-cancel>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>
    </div>
@stop
@push('script')
@endpush
