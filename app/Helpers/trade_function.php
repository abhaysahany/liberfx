<?php

use App\Models\SetRate;
use App\Models\TableCoins;
use App\Models\VoxaTrade;
use App\Models\BnixTrade;

function getVoxaPrice($time, $coins, $close)
{
    $var = SetRate::where([['time', $time], ['coin', $coins]])->first();
    if ($var->set_by == 'Auto') {
        if ($var->flow == 'High') {
            $ch = rand(1, 7);
            if ($ch == 1) {
                $value = '0.00' . rand(25, 65);
            } else {
                $value = '0.00' . rand(10, 19);
            }
            $change = (float)$value;
            $rand  = rand(1, 6);
            if ($rand == 1 || $rand == 3 || $rand == 5 || $rand == 6) {
                $price = number_format($close + $change, 4);
            } else {
                $price = number_format($close - $change, 4);
            }
        } elseif ($var->flow == 'Low') {
            $ch = rand(1, 7);
            if ($ch == 1) {
                $value = '0.00' . rand(25, 65);
            } else {
                $value = '0.00' . rand(10, 19);
            }
            $change = (float)$value;
            $rand  = rand(1, 6);
            if ($rand == 1 || $rand == 3 || $rand == 5 || $rand == 6) {
                $price = number_format($close - $change, 4);
            } else {
                $price = number_format($close + $change, 4);
            }
        } else {
            $value = '0.00' . rand(15, 35);
            $change = (float)$value;
            $rand  = rand(1, 4);
            if ($rand == 1 || $rand == 2) {
                $price = number_format($close - $change, 4);
            } else {
                $price = number_format($close + $change, 4);
            }
        }
    } elseif ($var->set_by == 'Admin') {
        if ($var->flow == 'High') {
            $ch = $var->change;
            if (rand(1, 6) == 1) {
                $change = ($close / 100 * $ch);
                $price = number_format($close + $change, 4);
            } else {
                $change = ($close / 100 * $ch);
                $price = number_format($close + $change, 4);
            }
        } elseif ($var->flow == 'Low') {
            $ch = $var->change;
            if (rand(1, 6) == 1) {
                $change = ($close / 100 * $ch);
                $price = number_format($close + $change, 4);
            } else {
                $change = ($close / 100 * $ch);
                $price = number_format($close - $change, 4);
            }
        }
    }

    return $price;
}

function getBnixPrice($time, $coins, $close)
{
    $var = SetRate::where([['time', $time], ['coin', $coins]])->first();
    if ($var->set_by == 'Auto') {
        if ($var->flow == 'High') {
            $ch = rand(1, 7);
            if ($ch == 1) {
                $value = '0.00' . rand(80, 99);
            } else {
                $value = '0.00' . rand(20, 59);
            }
            $change = (float)$value;
            $rand  = rand(1, 6);
            if ($rand == 1 || $rand == 3 || $rand == 5 || $rand == 6) {
                $price = number_format($close + $change, 4);
            } else {
                $price = number_format($close - $change, 4);
            }
        } elseif ($var->flow == 'Low') {
            $ch = rand(1, 7);
            if ($ch == 1) {
                $value = '0.00' . rand(80, 99);
            } else {
                $value = '0.00' . rand(20, 59);
            }
            $change = (float)$value;
            $rand  = rand(1, 6);
            if ($rand == 1 || $rand == 3 || $rand == 5 || $rand == 6) {
                $price = number_format($close - $change, 4);
            } else {
                $price = number_format($close + $change, 4);
            }
        } else {
            $value = '0.00' . rand(45, 79);
            $change = (float)$value;
            $rand  = rand(1, 4);
            if ($rand == 1 || $rand == 2) {
                $price = number_format($close - $change, 4);
            } else {
                $price = number_format($close + $change, 4);
            }
        }
    } elseif ($var->set_by == 'Admin') {
        if ($var->flow == 'High') {
            $ch = $var->change;
            if (rand(1, 6) == 1) {
                $change = ($close / 100 * $ch);
                $price = number_format($close + $change, 4);
            } else {
                $change = ($close / 100 * $ch);
                $price = number_format($close + $change, 4);
            }
        } elseif ($var->flow == 'Low') {
            $ch = $var->change;
            if (rand(1, 6) == 1) {
                $change = ($close / 100 * $ch);
                $price = number_format($close + $change, 4);
            } else {
                $change = ($close / 100 * $ch);
                $price = number_format($close - $change, 4);
            }
        }
    }

    return $price;
}

//set coins flow functions
function setVoxaFlow($time, $close)
{
    $coin = 'VOXA-USDT';
    $var = SetRate::where([['time', $time], ['coin', $coin]])->first();
    if (!$var) {
        $base = TableCoins::where('code', $coin)->first();
        $base_high = $base->base_price + ($base->base_price / 100 * 0.50);
        $base_low = $base->base_price - ($base->base_price / 100 * 0.50);
        $limit = rand(1, 3);
        if ($close >= $base_high) {
            $flow = 'Low';
            $limit = rand(2, 4);
        } elseif ($close <= $base_low) {
            $flow = 'High';
            $limit = rand(2, 4);
        } else {
            $range = rand(1, 8);
            if ($range == 1) {
                $flow = 'High';
            } elseif ($range == 2) {
                $flow = 'Low';
            } else {
                $flow = 'Range';
                $limit = rand(3, 8);
            }
        }

        for ($i = 0; $i < $limit; $i++) {

            $time = date('Y-m-d H:i:0', strtotime('+' . $i . ' minute'));
            $var = new SetRate();
            $var->coin = $coin;
            $var->time = $time;
            $var->flow = $flow;
            $var->save();
        }
    }
}

function setBnixFlow($time, $close)
{
    $coin = 'BNIX-USDT';
    $var = SetRate::where([['time', $time], ['coin', $coin]])->first();
    if (!$var) {
        $base = TableCoins::where('code', $coin)->first();
        $base_high = $base->base_price + ($base->base_price / 100 * 0.50);
        $base_low = $base->base_price - ($base->base_price / 100 * 0.50);
        $limit = rand(1, 3);
        if ($close >= $base_high) {
            $flow = 'Low';
            $limit = rand(2, 4);
        } elseif ($close <= $base_low) {
            $flow = 'High';
            $limit = rand(2, 4);
        } else {
            $range = rand(1, 8);
            if ($range == 1) {
                $flow = 'High';
            } elseif ($range == 2) {
                $flow = 'Low';
            } else {
                $flow = 'Range';
                $limit = rand(3, 8);
            }
        }

        for ($i = 0; $i < $limit; $i++) {

            $time = date('Y-m-d H:i:0', strtotime('+' . $i . ' minute'));
            $var = new SetRate();
            $var->coin = $coin;
            $var->time = $time;
            $var->flow = $flow;
            $var->save();
        }
    }
}


function precentChange($pre_change)
{
    if ($pre_change < 0) {
        $ct = "<span class='color-price-down'>" . number_format($pre_change, 2) . "%</span>";
    } else {
        $ct = "<span class='color-price-up'>+" . number_format($pre_change, 2) . "%</span>";
    }

    return $ct;
}

function getDifference($diff)
{
    if ($diff < 0) {
        $df = "<span class='color-price-down'>" . $diff . "</span>";
    } else {
        $df = "<span class='color-price-up'>+" . $diff . "</span>";
    }

    return $df;
}

function getClose($diff, $cls)
{
    if ($diff < 0) {
        $close = "<span class='color-price-down'>" . number_format($cls, 4) . "</span>";
    } else {
        $close = "<span class='color-price-up'>" . number_format($cls, 4) . "</span>";
    }

    return $close;
}

function getMarketPrice($cn)
{
    $cleanCn = str_replace(['/', '-', ' '], '', strtoupper($cn));
    $check = TableCoins::where('coin', $cn)->orWhere('code', $cn)->first();

    if ($check && ($check->prefix == 'BINANCE' || $check->prefix == 'BINANCEUS')) {
        $symbol = $cleanCn; // e.g. BTCUSDT

        try {
            $cachedPrice = \Illuminate\Support\Facades\Cache::remember('crypto_price_' . $symbol, 4, function () use ($symbol) {
                $ctx = stream_context_create([
                    'http' => [
                        'timeout' => 2, // 2 seconds strict timeout to prevent hangs
                        'ignore_errors' => true
                    ]
                ]);

                // Try Binance Vision unblocked mirror first, then standard Binance
                $endpoints = [
                    "https://data-api.binance.vision/api/v3/ticker/price?symbol={$symbol}",
                    "https://api.binance.com/api/v3/ticker/price?symbol={$symbol}"
                ];

                foreach ($endpoints as $url) {
                    $response = @file_get_contents($url, false, $ctx);
                    if ($response) {
                        $data = json_decode($response, true);
                        if (isset($data['price']) && is_numeric($data['price']) && floatval($data['price']) > 0) {
                            return floatval($data['price']);
                        }
                    }
                }

                return null;
            });

            if ($cachedPrice && $cachedPrice > 0) {
                if ($check && abs(floatval($check->base_price) - $cachedPrice) > 0.0001) {
                    try {
                        $check->base_price = $cachedPrice;
                        $check->save();
                    } catch (\Throwable $th) {}
                }
                return [
                    'code' => 1,
                    'data' => $cachedPrice
                ];
            }
        } catch (\Throwable $e) {
            // Safe fallback below
        }

        $fallbackPrice = ($check && $check->base_price > 0) ? floatval($check->base_price) : 1.0;
        return [
            'code' => 1,
            'data' => $fallbackPrice
        ];
    } else {
        // Real-Time Forex Rates (TradingView -> Yahoo Finance -> Open ER API -> DB Fallback)
        $prefix = ($check && !empty($check->prefix)) ? strtoupper($check->prefix) : 'FX';

        try {
            $liveForexPrice = \Illuminate\Support\Facades\Cache::remember('forex_live_' . $cleanCn, 4, function () use ($cleanCn, $prefix) {
                // 1. TradingView Real-Time Scanner (matches chart tick exactly)
                $tickers = array_values(array_unique([
                    "{$prefix}:{$cleanCn}",
                    "FX:{$cleanCn}",
                    "FX_IDC:{$cleanCn}",
                    "OANDA:{$cleanCn}"
                ]));
                $tvPayload = json_encode([
                    'symbols' => ['tickers' => $tickers],
                    'columns' => ['close']
                ]);
                $tvCtx = stream_context_create([
                    'http' => [
                        'method' => 'POST',
                        'header' => "Content-Type: application/json\r\nUser-Agent: Mozilla/5.0\r\n",
                        'content' => $tvPayload,
                        'timeout' => 2,
                        'ignore_errors' => true
                    ]
                ]);
                $tvResp = @file_get_contents('https://scanner.tradingview.com/global/scan', false, $tvCtx);
                if ($tvResp) {
                    $tvJson = json_decode($tvResp, true);
                    if (isset($tvJson['data'][0]['d'][0]) && is_numeric($tvJson['data'][0]['d'][0]) && floatval($tvJson['data'][0]['d'][0]) > 0) {
                        return round(floatval($tvJson['data'][0]['d'][0]), 5);
                    }
                }

                // 2. Yahoo Finance Real-Time FX Quote
                $yfCtx = stream_context_create([
                    'http' => [
                        'method' => 'GET',
                        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n",
                        'timeout' => 2,
                        'ignore_errors' => true
                    ]
                ]);
                $yfUrls = [
                    "https://query1.finance.yahoo.com/v8/finance/chart/{$cleanCn}=X?interval=1m&range=1d",
                    "https://query2.finance.yahoo.com/v8/finance/chart/{$cleanCn}=X?interval=1m&range=1d"
                ];
                foreach ($yfUrls as $yfUrl) {
                    $yfResp = @file_get_contents($yfUrl, false, $yfCtx);
                    if ($yfResp) {
                        $yfJson = json_decode($yfResp, true);
                        $metaPrice = $yfJson['chart']['result'][0]['meta']['regularMarketPrice'] ?? null;
                        if (is_numeric($metaPrice) && floatval($metaPrice) > 0) {
                            return round(floatval($metaPrice), 5);
                        }
                    }
                }

                return null;
            });

            if ($liveForexPrice && $liveForexPrice > 0) {
                if ($check && abs(floatval($check->base_price) - $liveForexPrice) > 0.00001) {
                    try {
                        $check->base_price = $liveForexPrice;
                        $check->save();
                    } catch (\Throwable $th) {}
                }

                return [
                    'code' => 1,
                    'data' => $liveForexPrice
                ];
            }
        } catch (\Throwable $e) {
            // Fall through to secondary daily API
        }

        // 3. Fallback: Open Exchange API (60s cache)
        try {
            $rates = \Illuminate\Support\Facades\Cache::remember('forex_rates_usd', 60, function () {
                $ctx = stream_context_create([
                    'http' => [
                        'timeout' => 3,
                        'ignore_errors' => true
                    ]
                ]);
                $json = @file_get_contents('https://open.er-api.com/v6/latest/USD', false, $ctx);
                $res = json_decode($json, true);
                return (isset($res['result']) && $res['result'] === 'success') ? $res['rates'] : null;
            });

            if ($rates) {
                $base = substr($cleanCn, 0, 3);
                $quote = substr($cleanCn, -3);

                if ($base === 'USD' && isset($rates[$quote])) {
                    $price = $rates[$quote];
                } elseif ($quote === 'USD' && isset($rates[$base]) && $rates[$base] > 0) {
                    $price = round(1 / $rates[$base], 5);
                } elseif (isset($rates[$base], $rates[$quote]) && $rates[$base] > 0) {
                    $price = round($rates[$quote] / $rates[$base], 5);
                } else {
                    $price = 1.0;
                }

                return [
                    'code' => 1,
                    'data' => $price
                ];
            }
        } catch (\Throwable $e) {
            // fallback below
        }

        $fallbackPrice = ($check && $check->base_price > 0) ? floatval($check->base_price) : 1.1170;
        return [
            'code' => 1,
            'data' => $fallbackPrice
        ];
    }
}

function getJWttoken()
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, "https://api.nowpayments.io/v1/auth");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    $post = array(
        "email" => "iroxfxi@gmail.com",
        "password" => "Liberfx@2026#"
    );

    $post = json_encode($post);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $post);
    curl_setopt($curl, CURLOPT_POST, 1);

    $headers = array();
    $headers[] = "Content-Type: application/json";
    $headers[] = "x-api-key: D7X3YPG-XV9MPJT-H5HXZPV-8RR40DP";
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($curl);
    curl_close($curl);
    $response = json_decode($result, true);
    return $response['token'];
}
