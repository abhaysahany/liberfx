@extends('member.layouts.main')
@section('title', 'Prime Yield')
@section('container')

    <style>
        .py-card {
            background: #0d183d;
            border: 1px solid rgba(56, 189, 248, 0.18);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
        }
        .py-header {
            background: linear-gradient(135deg, #0a1438 0%, #162a6b 100%);
            border-bottom: 1px solid rgba(56, 189, 248, 0.18);
            padding: 20px 26px;
        }
        .py-hero {
            background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.16), transparent 55%),
                        linear-gradient(135deg, #091336 0%, #13255f 100%);
            border: 1px solid rgba(56, 189, 248, 0.22);
            border-radius: 16px;
            padding: 28px 20px;
        }
        .py-timer-box {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 14px;
            min-width: 84px;
            padding: 14px 12px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .py-timer-num {
            font-size: 2rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }
        .py-timer-label {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
        }
        .py-condition-box {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.12) 0%, rgba(30, 58, 138, 0.28) 100%);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-left: 4px solid #38bdf8;
            border-radius: 12px;
            padding: 16px 18px;
            color: #e2e8f0;
        }
        .py-milestone {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 10px 14px;
            color: #cbd5e1;
        }
        .py-milestone.done {
            background: rgba(34, 197, 94, 0.14);
            border-color: rgba(34, 197, 94, 0.45);
            color: #bbf7d0;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 col-12">
                    <div class="card py-card">
                        <div class="py-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h4 class="text-white fw-bold mb-1">Prime Yield — 30 Level Unlock</h4>
                                <p class="text-white-50 small mb-0">20-Day Qualification Window</p>
                            </div>
                            @if ($timerState === 'achieved')
                                <span class="badge bg-success px-3 py-2 rounded-pill">30 Levels Unlocked</span>
                            @elseif ($timerState === 'active')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Time Remaining</span>
                            @elseif ($timerState === 'upcoming')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Starts Soon</span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-pill">{{ $isOldUser ? 'Missed (20-Level Plan)' : 'Missed' }}</span>
                            @endif
                        </div>

                        <div class="card-body p-4">
                            <div class="py-hero text-center mb-4">
                                @if ($timerState === 'achieved')
                                    <p class="text-info text-uppercase fw-semibold small mb-2">Congratulations!</p>
                                    <h2 class="text-success fw-bold mb-2">30 Level Income Unlocked</h2>
                                    <p class="text-white-50 mb-0">You have completed {{ $requiredDirects }} new lending directs within the 20-day window.</p>
                                @elseif ($timerState === 'expired')
                                    <p class="text-danger text-uppercase fw-semibold small mb-2">20-Day Window Ended</p>
                                    <h2 class="text-danger fw-bold mb-2">Eligibility Missed</h2>
                                    <p class="text-white-50 mb-0">
                                        {{ $isOldUser
                                            ? 'You missed the 20-day target to unlock 30 levels. Your existing 20-Level plan continues.'
                                            : 'You missed the 20-day target of 2 new directs, so Level Income is not active.' }}
                                    </p>
                                    <p class="text-white-50 small mb-0 mt-2">
                                        Window: <span class="text-white">{{ date('d M Y H:i', strtotime($windowStart)) }}</span> — <span class="text-white">{{ date('d M Y H:i', strtotime($windowEnd)) }}</span>
                                    </p>
                                @else
                                    <p class="text-info text-uppercase fw-semibold small mb-3" style="letter-spacing: 0.08em;">
                                        {{ $timerState === 'upcoming' ? '20-Day Window Starts In' : 'Remaining Time to Unlock 30 Levels' }}
                                    </p>
                                    <div id="primeYieldTimer" class="d-flex justify-content-center align-items-center gap-2 gap-sm-3 my-3 flex-wrap">
                                        <div class="py-timer-box"><div id="pyDays" class="py-timer-num">00</div><div class="py-timer-label">Days</div></div>
                                        <div class="py-timer-box"><div id="pyHours" class="py-timer-num">00</div><div class="py-timer-label">Hours</div></div>
                                        <div class="py-timer-box"><div id="pyMinutes" class="py-timer-num">00</div><div class="py-timer-label">Minutes</div></div>
                                        <div class="py-timer-box"><div id="pySeconds" class="py-timer-num">00</div><div class="py-timer-label">Seconds</div></div>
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
                                    <span class="text-white fw-semibold">New Lending Directs Progress</span>
                                    <span class="badge bg-dark border border-info text-info px-3 py-1">{{ min($directsCount, $requiredDirects) }} / {{ $requiredDirects }} Directs</span>
                                </div>
                                <div class="progress mb-3" style="height: 12px; background: rgba(255,255,255,0.08); border-radius: 999px;">
                                    <div class="progress-bar {{ $isAchieved ? 'bg-success' : 'bg-info' }}" style="width: {{ $progress }}%; border-radius: 999px;"></div>
                                </div>
                                <div class="row g-2">
                                    @for ($step = 1; $step <= $requiredDirects; $step++)
                                        <div class="col-6">
                                            <div class="py-milestone d-flex align-items-center justify-content-between {{ $directsCount >= $step ? 'done' : '' }}">
                                                <span class="small fw-semibold">Direct #{{ $step }}</span>
                                                <span class="badge {{ $directsCount >= $step ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $directsCount >= $step ? 'Completed' : 'Pending' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="py-condition-box">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="material-symbols-outlined text-info mt-1" style="font-size: 20px;">info</i>
                                    <div>
                                        <div class="fw-bold text-white mb-1">Eligibility Condition</div>
                                        <div class="small" style="color: #cbd5e1; line-height: 1.6;">
                                            Complete <strong class="text-info">2 new lending directs</strong> within the <strong class="text-white">20-day window</strong> to unlock <strong class="text-success">Level 21 to Level 30</strong> income.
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
                        const timerEl = document.getElementById('primeYieldTimer');
                        if (timerEl) {
                            timerEl.innerHTML = '<div class="py-2"><h3 class="text-danger fw-bold mb-1">Eligibility Missed</h3><p class="text-white-50 mb-0">The 20-day window has ended.</p></div>';
                        }
                        return;
                    }
                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                    const minutes = Math.floor((diff / (1000 * 60)) % 60);
                    const seconds = Math.floor((diff / 1000) % 60);

                    document.getElementById('pyDays').textContent = String(days).padStart(2, '0');
                    document.getElementById('pyHours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('pyMinutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('pySeconds').textContent = String(seconds).padStart(2, '0');
                }

                updateTimer();
                setInterval(updateTimer, 1000);
            })();
        </script>
    @endif
@endsection
