@extends('member.layouts.main')
@section('title', 'Lending')
@section('container')

    <!--**********************************
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Content body start
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            ***********************************-->
    <div class="content-body lending-page">
        <div class="container-fluid">
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="col-12">
                        @if (session()->has('successMsg'))
                            <div class="alert alert-success lending-alert text-warning" role="alert">
                                {{ session('successMsg') }}
                            </div>
                        @endif
                        @if (session()->has('failedMsg'))
                            <div class="alert alert-danger lending-alert text-white" role="alert">
                                {{ session('failedMsg') }}
                            </div>
                        @endif
                        <div class="card lending-main-card lending-shell-card">
                            <div class="card-header lending-header">
                                <div class="lending-heading-wrap">
                                    <h4 class="card-title mb-1">Lending Creation</h4>
                                    <p class="lending-subtitle mb-0">Choose your plan and start a structured monthly return
                                        strategy.</p>
                                </div>
                            </div>
                            <div class="card-body lending-body">
                                <div class="basic-form lending-basic-form">
                                    <!--<div class="lending-plan-glance">-->
                                    <!--    <div class="lending-glance-item core">-->
                                    <!--        <span class="label">Core</span>-->
                                    <!--        <strong>$100 Min</strong>-->
                                    <!--    </div>-->
                                    <!--    <div class="lending-glance-item lime">-->
                                    <!--        <span class="label">Lime</span>-->
                                    <!--        <strong>$200 Min</strong>-->
                                    <!--    </div>-->
                                    <!--    <div class="lending-glance-item droid">-->
                                    <!--        <span class="label">Droid</span>-->
                                    <!--        <strong>$300 Min</strong>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <!--<div class="lending-market-strip">-->
                                    <!--    <span class="pill">Capital Protection</span>-->
                                    <!--    <span class="pill">Flexible Plan Switch</span>-->
                                    <!--    <span class="pill">Auto Monthly Payout</span>-->
                                    <!--</div>-->
                                    <ul class="nav nav-pills justify-content-center mb-4 light lending-pills">
                                        <li class=" nav-item">
                                            <a href="#navpills-micro"
                                                class="nav-link active lending-plan-link lending-plan-micro"
                                                data-bs-toggle="tab" aria-expanded="true">Micro Plan <span
                                                    class="badge bg-warning text-dark ms-1"
                                                    style="font-size: 10px; font-weight: 700; border-radius: 12px; padding: 2px 7px;">Coming
                                                    Soon</span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#navpills-1" class="nav-link lending-plan-link lending-plan-core"
                                                data-bs-toggle="tab" aria-expanded="false">Core Plan</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#navpills-2" class="nav-link lending-plan-link lending-plan-lime"
                                                data-bs-toggle="tab" aria-expanded="false">Lime Plan</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#navpills-3" class="nav-link lending-plan-link lending-plan-droid"
                                                data-bs-toggle="tab" aria-expanded="false">Droid Plan</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content lending-tab-content">
                                        <div id="navpills-micro"
                                            class="tab-pane active lending-tab-pane lending-micro-pane">
                                            @php
                                                // Set to true in future to easily open Micro Plan
                                                $microPlanActive = false;
                                            @endphp

                                            @if ($microPlanActive)
                                                <!-- ==============================================
                                                                 MICRO PLAN (PRESERVED FOR FUTURE ACTIVATION)
                                                                 ============================================== -->
                                                <div class="row g-3 px-3 justify-content-between lending-plan-row">
                                                    <div class="col-xl-6 lending-form-col">
                                                        <form action="{{ route('MicroLending') }}" method="post"
                                                            class="myForm lending-form lending-micro-form">
                                                            @csrf
                                                            <div class="mb-3 lending-field">
                                                                <label class="form-label">I want to lend</label>
                                                                <div class="input-group ">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Minimum Amount 50 USDT" name="amount"
                                                                        id="micamount" required>
                                                                    <button class="btn btn-outline-primary dropdown-toggle"
                                                                        type="button" data-bs-toggle="dropdown"
                                                                        aria-expanded="false">USDT</button>

                                                                </div>
                                                                <span class="text-danger" id="micmsg"></span>
                                                                @error('amount')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <label class="form-label">Fund Wallet</label>
                                                            <div class="input-group mb-3 lending-field">
                                                                <input type="text" class="form-control"
                                                                    value="{{ $data['p2p_wallet'] }}" readonly>
                                                            </div>
                                                            <label class="form-label">Liberfx PIN</label>
                                                            <div class="input-group mb-3 lending-field">
                                                                <input type="password" class="form-control"
                                                                    placeholder="Liberfx PIN" name="pin" required>

                                                            </div>
                                                            @error('pin')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                            <div class="mb-3 lending-action-row">
                                                                <input type="hidden" class="form-control"
                                                                    value="{{ $data['memberid'] }}" name="memberid">
                                                                <button
                                                                    class="btn btn-primary  btn-block mt-3 float-end subBtn lending-submit-btn lending-micro-btn"
                                                                    id="micbtn">Start
                                                                    Investment Now</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="col-xl-5 lending-timeline-col">
                                                        <div id="DZ_W_TimeLine11_micro"
                                                            class="widget-timeline dlab-scroll  px-4 my-4 style-1 height370 lending-timeline lending-micro-timeline">
                                                            <ul class="timeline lending-timeline-list">
                                                                <li>
                                                                    <div class="timeline-badge primary"></div>
                                                                    <a class="timeline-panel" href="#">
                                                                        <span>Starting Of Lending</span>
                                                                        <h6 class="mb-0">Micro Plan (Liberfx
                                                                            Lending)<strong
                                                                                class="text-primary">$50</strong>.</h6>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <div class="timeline-badge info">
                                                                    </div>
                                                                    <a class="timeline-panel" href="#">
                                                                        <span>Interest On Investment</span>
                                                                        <h6 class="mb-0">10 % Monthly (Sunday Profit
                                                                            Closed)</h6>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <div class="timeline-badge success">
                                                                    </div>
                                                                    <a class="timeline-panel" href="#">
                                                                        <span>Investment Duration</span>
                                                                        <h6 class="mb-0">Total Investment duration
                                                                            <strong class="text-danger">Unlimited.</strong>
                                                                        </h6>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <div class="timeline-badge warning">
                                                                    </div>
                                                                    <a class="timeline-panel" href="#">
                                                                        <span>Investment Break</span>
                                                                        <h6 class="mb-0">Lending Break Option - No
                                                                        </h6>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <!-- ==============================================
                                                                 COMING SOON VIEW (START: 01.01.2027)
                                                                 ============================================== -->
                                                <div class="row justify-content-center py-4">
                                                    <div class="col-xl-8 col-lg-10 col-md-12">
                                                        <div class="p-5 text-center text-white"
                                                            style="background: linear-gradient(135deg, rgba(23, 27, 44, 0.95), rgba(14, 18, 30, 0.98)); border: 1px solid rgba(255, 193, 7, 0.3); border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.45); backdrop-filter: blur(12px);">
                                                            <div class="mb-3">
                                                                <div class="d-inline-flex align-items-center justify-content-center"
                                                                    style="width: 76px; height: 76px; background: rgba(255, 193, 7, 0.12); border: 2px solid rgba(255, 193, 7, 0.45); border-radius: 50%;">
                                                                    <i
                                                                        class="fas fa-hourglass-half fa-2x text-warning"></i>
                                                                </div>
                                                            </div>

                                                            <div class="mb-2">
                                                                <span
                                                                    class="badge bg-warning text-dark px-3 py-2 text-uppercase"
                                                                    style="font-size: 11px; letter-spacing: 1.5px; font-weight: 800; border-radius: 30px;">
                                                                    Coming Soon
                                                                </span>
                                                            </div>

                                                            <h3 class="fw-bold mb-2 text-white">Micro Plan (Liberfx
                                                                Lending)</h3>

                                                            <div class="d-inline-flex align-items-center my-3 px-4 py-2"
                                                                style="background: rgba(255, 255, 255, 0.05); border: 1px dashed rgba(255, 193, 7, 0.6); border-radius: 12px;">
                                                                <i class="fas fa-calendar-alt text-warning me-2 fs-16"></i>
                                                                <span class="text-warning fw-bold fs-16"
                                                                    style="letter-spacing: 0.5px;">
                                                                    Start- 01.01.2027
                                                                </span>
                                                            </div>

                                                            <p class="text-muted mt-2 mb-4"
                                                                style="max-width: 480px; margin: 0 auto; font-size: 14px; line-height: 1.6;">
                                                                Micro Plan ($50 minimum lending) is scheduled to start on
                                                                <strong>January 1st, 2027</strong>. In the meantime, you can
                                                                participate in our other active plans.
                                                            </p>

                                                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                                <button type="button" class="btn btn-primary px-4 py-2"
                                                                    onclick="$('a[href=\'#navpills-1\']').tab('show');"
                                                                    style="border-radius: 25px; font-weight: 600;">
                                                                    View Core Plan <i class="fas fa-arrow-right ms-2"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div id="navpills-1" class="tab-pane lending-tab-pane lending-core-pane">
                                            <!--<div class="lending-pane-banner core">-->
                                            <!--    <span class="name">Core Plan</span>-->
                                            <!--    <span class="meta">10% Monthly Return</span>-->
                                            <!--    <span class="meta">$100 Minimum</span>-->
                                            <!--</div>-->
                                            <div class="row g-3 px-3 justify-content-between lending-plan-row">
                                                <div class="col-xl-6 lending-form-col">
                                                    <form action="{{ route('CoreLending') }}" method="post"
                                                        class="myForm lending-form lending-core-form">
                                                        @csrf
                                                        <div class="mb-3 lending-field">
                                                            <label class="form-label">I want to lend</label>
                                                            <div class="input-group ">
                                                                <input type="text" class="form-control"
                                                                    placeholder="Minimum Amount 100 USDT" name="amount"
                                                                    id="lylamount" required>
                                                                <button class="btn btn-outline-primary dropdown-toggle"
                                                                    type="button" data-bs-toggle="dropdown"
                                                                    aria-expanded="false">USDT</button>

                                                            </div>
                                                            <span class="text-danger" id="lylmsg"></span>
                                                            @error('amount')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>


                                                        <label class="form-label">Fund Wallet</label>
                                                        <div class="input-group mb-3 lending-field">
                                                            <input type="text" class="form-control"
                                                                value="{{ $data['p2p_wallet'] }}" readonly>
                                                        </div>
                                                        <label class="form-label">Liberfx PIN</label>
                                                        <div class="input-group mb-3 lending-field">
                                                            <input type="password" class="form-control"
                                                                placeholder="Liberfx PIN" name="pin" required>

                                                        </div>
                                                        @error('pin')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                        <div class="mb-3 lending-action-row">
                                                            <input type="hidden" class="form-control"
                                                                value="{{ $data['memberid'] }}" name="memberid">
                                                            <button
                                                                class="btn btn-primary  btn-block mt-3 float-end subBtn lending-submit-btn lending-core-btn"
                                                                id="lylbtn">Start
                                                                Investment Now</button>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-xl-5 lending-timeline-col">
                                                    <div id="DZ_W_TimeLine11"
                                                        class="widget-timeline dlab-scroll  px-4 my-4 style-1 height370 lending-timeline lending-core-timeline">
                                                        <ul class="timeline lending-timeline-list">
                                                            <li>
                                                                <div class="timeline-badge primary"></div>
                                                                <a class="timeline-panel " href="#">
                                                                    <span>Starting Of Lending</span>
                                                                    <h6 class="mb-0">Core Plan (Liberfx Lending)<strong
                                                                            class="text-primary">$100</strong>.</h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge info">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Interest On Investment</span>
                                                                    <h6 class="mb-0">10 % Monthly</h6>

                                                                </a>
                                                            </li>
                                                            {{-- <li>
                                                                <div class="timeline-badge danger">
                                                                </div>
                                                                <a class="timeline-panel " href="#">
                                                                    <span>Increment of Interest</span>
                                                                    <h6 class="mb-0">Every after 6 Months Increment <strong
                                                                            class="text-warning">1.5%</strong></h6>
                                                                </a>
                                                            </li> --}}
                                                            <li>
                                                                <div class="timeline-badge success">
                                                                </div>
                                                                <a class="timeline-panel " href="#">
                                                                    <span>Investment Duration</span>
                                                                    <h6 class="mb-0">Total Investment duration <strong
                                                                            class="text-danger">Unlimited.</strong>
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge warning">
                                                                </div>
                                                                <a class="timeline-panel " href="#">
                                                                    <span>Investment Break</span>
                                                                    <h6 class="mb-0">Monthly Investment Break Available
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="navpills-2" class="tab-pane lending-tab-pane lending-lime-pane">
                                            <!--<div class="lending-pane-banner lime">-->
                                            <!--    <span class="name">Lime Plan</span>-->
                                            <!--    <span class="meta">10% Monthly Return</span>-->
                                            <!--    <span class="meta">$200 Minimum</span>-->
                                            <!--</div>-->
                                            <div class="row g-3 px-3 justify-content-between lending-plan-row">
                                                <div class="col-xl-6 lending-form-col">
                                                    <form action="{{ route('LimeLending') }}" method="post"
                                                        class="myForm lending-form lending-lime-form">
                                                        @csrf
                                                        <div class="mb-3 lending-field">
                                                            <label class="form-label">I want to lend</label>
                                                            <div class="input-group ">
                                                                <input type="text" class="form-control"
                                                                    placeholder="Minimum Amount 200 USDT" name="amount"
                                                                    id="ufdamount" required>
                                                                <button class="btn btn-outline-primary dropdown-toggle"
                                                                    type="button" data-bs-toggle="dropdown"
                                                                    aria-expanded="false">USDT</button>

                                                            </div>
                                                            <span class="text-danger" id="ufdmsg"></span>
                                                            @error('amount')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <label class="form-label">Fund Wallet</label>
                                                        <div class="input-group mb-3 lending-field">
                                                            <input type="text" class="form-control"
                                                                value="{{ $data['p2p_wallet'] }}" readonly>
                                                        </div>
                                                        <label class="form-label">Liberfx PIN</label>
                                                        <div class="input-group mb-3 lending-field">
                                                            <input type="password" class="form-control" name="pin"
                                                                placeholder="Liberfx PIN" required>

                                                        </div>
                                                        @error('pin')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                        <div class="mb-3 lending-action-row">
                                                            <input type="hidden" class="form-control"
                                                                value="{{ $data['memberid'] }}" name="memberid">
                                                            <button
                                                                class="btn btn-primary  btn-block mt-3 float-end subBtn lending-submit-btn lending-lime-btn"
                                                                id="ufdbtn">Start
                                                                Investment Now</button>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-xl-5 lending-timeline-col">
                                                    <div id="DZ_W_TimeLine11"
                                                        class="widget-timeline dlab-scroll  px-4 my-4 style-1 height370 lending-timeline lending-lime-timeline">
                                                        <ul class="timeline lending-timeline-list">
                                                            <li>
                                                                <div class="timeline-badge primary"></div>
                                                                <a class="timeline-panel " href="#">
                                                                    <span>Starting Of Lending</span>
                                                                    <h6 class="mb-0">Lime Plan (Liberfx
                                                                        Lending)<strong class="text-primary">$200</strong>.
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge info">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Interest On Investment</span>
                                                                    <h6 class="mb-0">10 % Monthly</h6>

                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge danger">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Increment of Interest</span>
                                                                    <h6 class="mb-0">Every after 6 Months Increment
                                                                        <strong class="text-warning">1.5%</strong>
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge success">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Investment Duration</span>
                                                                    <h6 class="mb-0">Total Investment duration <strong
                                                                            class="text-danger">36 Month.</strong>
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge warning">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Investment Break</span>
                                                                    <h6 class="mb-0">6 Months loacking period
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="navpills-3" class="tab-pane lending-tab-pane lending-droid-pane">
                                            <!--<div class="lending-pane-banner droid">-->
                                            <!--    <span class="name">Droid Plan</span>-->
                                            <!--    <span class="meta">10% Monthly Return</span>-->
                                            <!--    <span class="meta">$300 Minimum</span>-->
                                            <!--</div>-->
                                            <div class="row g-3 px-3 justify-content-between lending-plan-row">
                                                <div class="col-xl-6 lending-form-col">
                                                    <form action="{{ route('DroidLending') }}" method="post"
                                                        class="myForm lending-form lending-droid-form">
                                                        @csrf
                                                        <div class="mb-3 lending-field">
                                                            <label class="form-label">I want to lend</label>
                                                            <div class="input-group ">
                                                                <input type="text" class="form-control"
                                                                    placeholder="Minimum Amount 300 USDT" name="amount"
                                                                    id="vstamount" required>
                                                                <button class="btn btn-outline-primary dropdown-toggle"
                                                                    type="button" data-bs-toggle="dropdown"
                                                                    aria-expanded="false">USDT</button>

                                                            </div>
                                                            <span class="text-danger" id="vstmsg"></span>
                                                            @error('amount')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                        <label class="form-label">Fund Wallet</label>
                                                        <div class="input-group mb-3 lending-field">
                                                            <input type="text" class="form-control"
                                                                value="{{ $data['p2p_wallet'] }}" readonly>
                                                        </div>
                                                        <label class="form-label">Liberfx PIN</label>
                                                        <div class="input-group mb-3 lending-field">
                                                            <input type="password" class="form-control"
                                                                placeholder="Liberfx PIN" name="pin" required>

                                                        </div>
                                                        @error('pin')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                        <div class="mb-3 lending-action-row">
                                                            <input type="hidden" class="form-control"
                                                                value="{{ $data['memberid'] }}" name="memberid">
                                                            <button
                                                                class="btn btn-primary  btn-block mt-3 float-end subBtn lending-submit-btn lending-droid-btn"
                                                                id="vstbtn">Start
                                                                Investment Now</button>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-xl-5 lending-timeline-col">
                                                    <div id="DZ_W_TimeLine11"
                                                        class="widget-timeline dlab-scroll  px-4 my-4 style-1 height370 lending-timeline lending-droid-timeline">
                                                        <ul class="timeline lending-timeline-list">
                                                            <li>
                                                                <div class="timeline-badge primary"></div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Starting Of Lending</span>
                                                                    <h6 class="mb-0">Droid Plan (Liberfx Lending)<strong
                                                                            class="text-primary">$300</strong>.</h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge info">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Interest On Investment</span>
                                                                    <h6 class="mb-0">10 % Monthly</h6>

                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge danger">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Increment of Interest</span>
                                                                    <h6 class="mb-0">Every after 12 Months Increment
                                                                        <strong class="text-warning">3%</strong>
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge success">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Investment Duration</span>
                                                                    <h6 class="mb-0">Total Investment duration <strong
                                                                            class="text-danger">48 Month.</strong>
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <div class="timeline-badge warning">
                                                                </div>
                                                                <a class="timeline-panel" href="#">
                                                                    <span>Investment Break</span>
                                                                    <h6 class="mb-0">12 Months loacking period
                                                                    </h6>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--********************************** Content body end ***********************************-->
@endsection
