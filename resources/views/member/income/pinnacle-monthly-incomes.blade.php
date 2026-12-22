@extends('member.layouts.main')
@section('title', 'Pinnacle Monthly Income')
@section('container')

    <style>
        .pm-card {
            background: linear-gradient(155deg, #0b1641 0%, #102159 60%, #142a6e 100%);
            border: 1px solid rgba(56, 189, 248, 0.22);
            border-top: 3px solid #22c55e;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.28);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .pm-card:hover {
            transform: translateY(-3px);
            border-color: rgba(34, 197, 94, 0.55);
        }
        .pm-amount-box {
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(34, 197, 94, 0.28);
            border-radius: 12px;
            padding: 12px 14px;
        }
        .pm-stat-tile {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 10px 12px;
        }
        .pm-stat-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 2px;
        }
        .pm-stat-val {
            font-size: 0.92rem;
            font-weight: 700;
            color: #f8fafc;
        }
        .pm-pill {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            letter-spacing: 0.02em;
        }
        .pm-pill-cycle {
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: #7dd3fc;
        }
        .pm-pill-month {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #e2e8f0;
        }
        .pm-pill-rate {
            background: rgba(250, 204, 21, 0.14);
            border: 1px solid rgba(250, 204, 21, 0.45);
            color: #fde047;
        }
        .pm-pill-paid {
            background: rgba(34, 197, 94, 0.16);
            border: 1px solid rgba(34, 197, 94, 0.5);
            color: #86efac;
        }
        .pm-pill-unpaid {
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #fca5a5;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <h4 class="card-title mb-0">Pinnacle Monthly Income</h4>
                            @if (count($pinnacleMonthData) > 0)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                                        Entries: {{ count($pinnacleMonthData) }}
                                    </span>
                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        Total: ${{ number_format($pinnacleMonthData->where('status', 'Paid')->sum('amount'), 4) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            @if (count($pinnacleMonthData) > 0)
                                <div class="row g-3">
                                    @foreach ($pinnacleMonthData as $list)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                                            <div class="pm-card h-100 d-flex flex-column justify-content-between">
                                                <div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <div>
                                                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                                                <span class="pm-pill pm-pill-cycle">
                                                                    Cycle {{ $list['cycle'] }}
                                                                </span>
                                                                <span class="pm-pill pm-pill-month">
                                                                    Month {{ $list['installment'] }}/12
                                                                </span>
                                                            </div>
                                                            <div class="text-white-50 small mt-1">
                                                                {{ date('d M Y', strtotime($list['created_at'])) }}
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <span class="pm-pill pm-pill-rate">{{ $list['rate'] }}%</span>
                                                            @if ($list['status'] == 'Paid')
                                                                <span class="pm-pill pm-pill-paid">{{ $list['status'] }}</span>
                                                            @else
                                                                <span class="pm-pill pm-pill-unpaid">{{ $list['status'] }}</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="pm-amount-box d-flex align-items-center justify-content-between mb-3">
                                                        <div>
                                                            <div class="pm-stat-label">Monthly Share (5%)</div>
                                                            <div class="text-success fs-4 fw-bold" style="line-height: 1.1;">
                                                                ${{ number_format($list['amount'], 4) }}
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <div class="pm-stat-label">Direct Income</div>
                                                            <div class="text-warning fw-bold fs-6">
                                                                ${{ number_format($list['direct_income'], 4) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <div class="pm-stat-tile h-100">
                                                            <div class="pm-stat-label">Direct ID</div>
                                                            <div class="pm-stat-val text-info">{{ $list['direct_memberid'] }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="pm-stat-tile h-100">
                                                            <div class="pm-stat-label">Direct Name</div>
                                                            <div class="pm-stat-val text-truncate" title="{{ getName($list['direct_memberid']) }}">
                                                                {{ getName($list['direct_memberid']) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if ($list['from_date'] && $list['to_date'])
                                                        <div class="col-12">
                                                            <div class="pm-stat-tile d-flex align-items-center justify-content-between">
                                                                <span class="pm-stat-label mb-0">Income Period</span>
                                                                <span class="small fw-semibold text-white">
                                                                    {{ date('d M Y', strtotime($list['from_date'])) }} – {{ date('d M Y', strtotime($list['to_date'])) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <h4 class="text-muted mb-1">No Income Found</h4>
                                    <p class="text-muted small mb-0">Pinnacle monthly income will appear here on the 1st of each month.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
