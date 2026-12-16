@extends('member.layouts.main')
@section('title', 'Pinnacle Referral Income')
@section('container')

    <!--**********************************
                                                        Content body start
                                                    ***********************************-->
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Pinnacle Referral Income</h4>
                            </div>
                            <div class="card-body">
                                @if (count($pinnacleRefData) > 0)
                                    <div class="row">
                                        @foreach ($pinnacleRefData as $list)
                                            <div class="col-xl-4 col-lg-6 col-md-6 col-12 mb-3">
                                                <div class="card h-100 mb-0 border-0"
                                                    style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 18px rgba(0, 0, 0, 0.18);">
                                                    <div class="prot-blog h-100 position-relative"
                                                        style="background: linear-gradient(135deg, #09153F 0%, #102159 100%); padding: 22px 24px; border-radius: 16px; overflow: hidden;">
                                                        <div class="light-content-wrap"
                                                            style="position: relative; z-index: 2;">
                                                            <div
                                                                class="d-flex align-items-center justify-content-between mb-1">
                                                                <h5 class="text-white fw-bold mb-0">Cycle : <span
                                                                        class="text-info">{{ $list['cycle'] }}</span></h5>
                                                                <span
                                                                    class="badge bg-info text-dark">{{ $list['rate'] }}%</span>
                                                            </div>
                                                            <div class="fill mb-2">
                                                                <p class="mb-0 text-white text-opacity-75 small">Date :
                                                                    {{ date('d M Y', strtotime($list['created_at'])) }}</p>
                                                            </div>
                                                            <h6 class="mb-2 text-white d-flex align-items-center">
                                                                <svg class="me-2 flex-shrink-0" width="8"
                                                                    height="8" viewBox="0 0 9 9" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="4.5" cy="4.5" r="4.5"
                                                                        fill="#FCFCFC"></circle>
                                                                </svg>
                                                                <span class="text-white text-opacity-75 me-1">Direct ID
                                                                    :</span>
                                                                <strong
                                                                    class="text-warning">{{ $list['direct_memberid'] }}</strong>
                                                            </h6>
                                                            <h6 class="mb-2 text-white d-flex align-items-center">
                                                                <svg class="me-2 flex-shrink-0" width="8"
                                                                    height="8" viewBox="0 0 9 9" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="4.5" cy="4.5" r="4.5"
                                                                        fill="#FCFCFC"></circle>
                                                                </svg>
                                                                <span class="text-white text-opacity-75 me-1">Name
                                                                    :</span>
                                                                <strong
                                                                    class="text-warning">{{ getName($list['direct_memberid']) }}</strong>
                                                            </h6>
                                                            <h6 class="mb-2 text-white d-flex align-items-center">
                                                                <svg class="me-2 flex-shrink-0" width="8"
                                                                    height="8" viewBox="0 0 9 9" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="4.5" cy="4.5" r="4.5"
                                                                        fill="#FCFCFC"></circle>
                                                                </svg>
                                                                <span class="text-white text-opacity-75 me-1">Package
                                                                    :</span>
                                                                <strong
                                                                    class="text-warning">${{ number_format($list['package_amount'], 2) }}</strong>
                                                            </h6>
                                                            <h6 class="mb-2 text-white d-flex align-items-center">
                                                                <svg class="me-2 flex-shrink-0" width="8"
                                                                    height="8" viewBox="0 0 9 9" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="4.5" cy="4.5" r="4.5"
                                                                        fill="#FCFCFC"></circle>
                                                                </svg>
                                                                <span class="text-white text-opacity-75 me-1">Amount
                                                                    :</span>
                                                                <strong
                                                                    class="text-warning fs-5 fw-bold">${{ number_format($list['amount'], 4) }}</strong>
                                                            </h6>
                                                            <h6 class="mb-0 text-white d-flex align-items-center">
                                                                <svg class="me-2 flex-shrink-0" width="8"
                                                                    height="8" viewBox="0 0 9 9" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <circle cx="4.5" cy="4.5" r="4.5"
                                                                        fill="#FCFCFC"></circle>
                                                                </svg>
                                                                <span class="text-white text-opacity-75 me-2">Status
                                                                    :</span>
                                                                @if ($list['status'] == 'Paid')
                                                                    <span
                                                                        class="badge bg-success px-2 py-1">{{ $list['status'] }}</span>
                                                                @elseif ($list['status'] == 'Unpaid')
                                                                    <span
                                                                        class="badge bg-danger px-2 py-1">{{ $list['status'] }}</span>
                                                                @else
                                                                    <span
                                                                        class="badge bg-primary px-2 py-1">{{ $list['status'] }}</span>
                                                                @endif
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <h4 class="text-muted">No Income Found</h4>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
                                                        Content body end
                                                    ***********************************-->
@endsection
