@extends('member.layouts.main')
@section('title', 'Pinnacle Programe')
@section('container')

    <style>
        .pp-card {
            background: #0d183d;
            border: 1px solid rgba(56, 189, 248, 0.18);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
        }
        .pp-header {
            background: linear-gradient(135deg, #0a1438 0%, #162a6b 100%);
            border-bottom: 1px solid rgba(56, 189, 248, 0.18);
            padding: 20px 26px;
        }
        .pp-hero {
            background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.16), transparent 55%),
                        linear-gradient(135deg, #091336 0%, #13255f 100%);
            border: 1px solid rgba(56, 189, 248, 0.22);
            border-radius: 16px;
            padding: 28px 20px;
        }
        .pp-timer-box {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 14px;
            min-width: 84px;
            padding: 14px 12px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .pp-timer-num {
            font-size: 2rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }
        .pp-timer-label {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
        }
        .pp-condition-box {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.12) 0%, rgba(30, 58, 138, 0.28) 100%);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-left: 4px solid #38bdf8;
            border-radius: 12px;
            padding: 16px 18px;
            color: #e2e8f0;
        }
        .pp-milestone {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 10px 14px;
            color: #cbd5e1;
        }
        .pp-milestone.done {
            background: rgba(34, 197, 94, 0.14);
            border-color: rgba(34, 197, 94, 0.45);
            color: #bbf7d0;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 col-12">
                    <div class="card pp-card">
                        <div class="pp-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h4 class="text-white fw-bold mb-1">Pinnacle Programe — Cycle {{ $cycle }}</h4>
                                <p class="text-white-50 small mb-0">30-Day Qualification Window</p>
                            </div>
                            @if ($timerState === 'achieved')
                                <span class="badge bg-success px-3 py-2 rounded-pill">Pinnacle Eligible</span>
                            @elseif ($timerState === 'active')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Time Remaining</span>
                            @elseif ($timerState === 'upcoming')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Starts Soon</span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-pill">Missed</span>
                            @endif
                        </div>

                        <div class="card-body p-4">
                            <div class="pp-hero text-center mb-4">
                                @if ($timerState === 'achieved')
                                    <p class="text-info text-uppercase fw-semibold small mb-2">Cycle {{ $cycle }} Qualified</p>
                                    <h2 class="text-success fw-bold mb-2">Pinnacle Programe Active</h2>
                                    <p class="text-white-50 mb-0">
                                        Monthly Installments Paid: <strong class="text-white">{{ $maxInstallment }} / 12 Months</strong>
                                    </p>
                                @elseif ($timerState === 'expired')
                                    <p class="text-danger text-uppercase fw-semibold small mb-2">30-Day Window Ended</p>
                                    <h2 class="text-danger fw-bold mb-2">Pinnacle Eligibility Missed</h2>
                                    <p class="text-white-50 mb-0">
                                        You missed the 30-day target of completing {{ $requiredDirects }} new lending directs for Cycle {{ $cycle }}.
                                    </p>
                                    <p class="text-white-50 small mb-0 mt-2">
                                        Window: <span class="text-white">{{ date('d M Y H:i', strtotime($windowStart)) }}</span> — <span class="text-white">{{ date('d M Y H:i', strtotime($windowEnd)) }}</span>
                                    </p>
                                @else
                                    <p class="text-info text-uppercase fw-semibold small mb-3" style="letter-spacing: 0.08em;">
                                        {{ $timerState === 'upcoming' ? '30-Day Window Starts In' : 'Remaining Time to Qualify for Pinnacle Programe' }}
                                    </p>
                                    <div id="pinnacleTimer" class="d-flex justify-content-center align-items-center gap-2 gap-sm-3 my-3 flex-wrap">
                                        <div class="pp-timer-box"><div id="ppDays" class="pp-timer-num">00</div><div class="pp-timer-label">Days</div></div>
                                        <div class="pp-timer-box"><div id="ppHours" class="pp-timer-num">00</div><div class="pp-timer-label">Hours</div></div>
                                        <div class="pp-timer-box"><div id="ppMinutes" class="pp-timer-num">00</div><div class="pp-timer-label">Minutes</div></div>
                                        <div class="pp-timer-box"><div id="ppSeconds" class="pp-timer-num">00</div><div class="pp-timer-label">Seconds</div></div>
                                    </div>
                                    <p class="text-white-50 small mb-0 mt-3">
                                        Window: <span class="text-white">{{ date('d M Y H:i', strtotime($windowStart)) }}</span> — <span class="text-white">{{ date('d M Y H:i', strtotime($windowEnd)) }}</span>
                                    </p>
                                @endif
                            </div>

                            @php
                                $progress = min(100, ($directsCount / $requiredDirects) * 100);
                            @endphp
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-white fw-semibold">Cycle {{ $cycle }} Directs Progress</span>
                                    <span class="badge bg-dark border border-info text-info px-3 py-1">{{ min($directsCount, $requiredDirects) }} / {{ $requiredDirects }} Directs</span>
                                </div>
                                <div class="progress mb-3" style="height: 12px; background: rgba(255,255,255,0.08); border-radius: 999px;">
                                    <div class="progress-bar {{ $isAchieved ? 'bg-success' : 'bg-info' }}" style="width: {{ $progress }}%; border-radius: 999px;"></div>
                                </div>
                                <div class="row g-2">
                                    @for ($step = 1; $step <= $requiredDirects; $step++)
                                        <div class="{{ $requiredDirects == 4 ? 'col-md-3 col-sm-6 col-12' : 'col-sm-6 col-12' }}">
                                            <div class="pp-milestone d-flex align-items-center justify-content-between gap-2 {{ $directsCount >= $step ? 'done' : '' }}">
                                                <span class="small fw-semibold">Direct #{{ $step }}</span>
                                                <span class="badge {{ $directsCount >= $step ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $directsCount >= $step ? 'Completed' : 'Pending' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="pp-condition-box">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="material-symbols-outlined text-info mt-1" style="font-size: 20px;">workspace_premium</i>
                                    <div>
                                        <div class="fw-bold text-white mb-1">Pinnacle Condition &amp; Benefits</div>
                                        <div class="small" style="color: #cbd5e1; line-height: 1.6;">
                                            @if ($cycle == 1)
                                                Complete <strong class="text-info">4 new lending directs</strong> (2 level directs + 2 separate Pinnacle directs) within <strong class="text-white">30 days</strong> to qualify for <strong class="text-success">5% Monthly Income</strong> (for 12 months) &amp; <strong class="text-success">5% Referral Income</strong> on new directs added after eligibility.
                                            @else
                                                Complete <strong class="text-info">2 new lending directs</strong> within <strong class="text-white">30 days</strong> of Cycle {{ $cycle }} start to continue <strong class="text-success">5% Monthly Income</strong> (for 12 months) &amp; <strong class="text-success">5% Referral Income</strong> on subsequent directs.
                                            @endif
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

    @if ($targetTime)
        <script>
            (function () {
                const targetMs = new Date("{{ str_replace(' ', 'T', $targetTime) }}").getTime();
                const serverNowMs = new Date("{{ str_replace(' ', 'T', $serverNow) }}").getTime();
                const offsetMs = serverNowMs - Date.now();

                function updateTimer() {
                    const diff = targetMs - (Date.now() + offsetMs);
                    if (diff <= 0) {
                        const timerEl = document.getElementById('pinnacleTimer');
                        if (timerEl) {
                            timerEl.innerHTML = '<div class="py-2"><h3 class="text-danger fw-bold mb-1">Pinnacle Eligibility Missed</h3><p class="text-white-50 mb-0">The 30-day window has ended.</p></div>';
                        }
                        return;
                    }
                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                    const minutes = Math.floor((diff / (1000 * 60)) % 60);
                    const seconds = Math.floor((diff / 1000) % 60);

                    document.getElementById('ppDays').textContent = String(days).padStart(2, '0');
                    document.getElementById('ppHours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('ppMinutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('ppSeconds').textContent = String(seconds).padStart(2, '0');
                }

                updateTimer();
                setInterval(updateTimer, 1000);
            })();
        </script>
    @endif
@endsection
