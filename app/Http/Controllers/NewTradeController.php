<?php

namespace App\Http\Controllers;

use App\Models\MemberDetail;
use App\Models\TableCoins;
use App\Models\UserAsset;
use App\Models\UserOrder;
use Illuminate\Http\Request;

class NewTradeController extends Controller
{
    public function placeMarketOrder(Request $request)
    {
        $memberid = $request->post('memberid');
        $payamount = floatval($request->post('amount'));
        $amount = $payamount; //$payamount / 100 * 99.5;
        $fee = 0; //$payamount / 100 * 0.5;
        $coin_token = $request->post('token');
        $mprice = getMarketPrice($coin_token);
        if ($mprice['code'] == 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Server Error. Try some time later.'
            ]);
        }
        $price = floatval($mprice['data']);
        if ($price <= 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Invalid market price.'
            ]);
        }
        $quantity = number_format($amount / $price, 6, '.', '');

        $var = MemberDetail::where('memberid', $memberid)->first();
        if (!$var) {
            return response()->json([
                'code' => 0,
                'message' => 'Member not found'
            ]);
        }
        if ($payamount <= 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Invalid Amount Input. Please check carefully'
            ]);
        } elseif ($var->exng_wallet < $payamount) {
            return response()->json([
                'code' => 0,
                'message' => 'You do not have enough balance for buy this amount'
            ]);
        }
        $var->exng_wallet -= $payamount;
        $var->save();

        $ord = new UserOrder();
        $ord->memberid = $memberid;
        $ord->order_id = $memberid . time();
        $ord->order_time = date('Y-m-d H:i:s');
        $ord->coin_name = $coin_token;
        $ord->quantity = $quantity;
        $ord->price = $price;
        $ord->total_value = $amount;
        $ord->fee_deducted = $fee;
        $ord->order_type = 'BUY';
        $ord->price_type = 'Market';
        $ord->status = 'Pending';
        $ord->save();

        walletTransfer($memberid, $payamount, 'credit', $var->exng_wallet, 'Buy Order', 'Order Id No ' . $ord->order_id . ' executed at the price ' . $price . ' for ' . $quantity . ' ' . $coin_token);

        return response()->json([
            'code' => 1,
            'message' => 'Order has been placed & executed successfully'
        ]);
    }

    public function sellMarketOrder(Request $request)
    {
        $memberid = $request->post('memberid');
        $quantity = floatval($request->post('quantity'));
        $coin_token = $request->post('token');
        $mprice = getMarketPrice($coin_token);
        if ($mprice['code'] == 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Server Error. Try some time later.'
            ]);
        }
        if ($quantity <= 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Please enter valid quantity for sell'
            ]);
        }
        $price = floatval($mprice['data']);
        if ($price <= 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Invalid market price.'
            ]);
        }

        $amount = $price * $quantity;
        $fee =0; //$amount / 100 * 0.5;

        $var = MemberDetail::where('memberid', $memberid)->first();
        if (!$var) {
            return response()->json([
                'code' => 0,
                'message' => 'Member not found'
            ]);
        }
        if ($amount <= 0) {
            return response()->json([
                'code' => 0,
                'message' => 'Invalid Amount Input. Please check carefully'
            ]);
        } elseif ($var->exng_wallet < $amount) {
            return response()->json([
                'code' => 0,
                'message' => 'You do not have enough balance for sell this amount'
            ]);
        }
        $wallet = $var->exng_wallet;
        $var->exng_wallet -= $amount;
        $var->save();

        $ord = new UserOrder();
        $ord->memberid = $memberid;
        $ord->order_id = $memberid . time();
        $ord->order_time = date('Y-m-d H:i:s');
        $ord->coin_name = $coin_token;
        $ord->quantity = $quantity;
        $ord->price = $price;
        $ord->total_value = $amount;
        $ord->fee_deducted = $fee;
        $ord->order_type = 'SELL';
        $ord->price_type = 'Market';
        $ord->status = 'Pending';
        $ord->save();

        walletTransfer($memberid, $amount - $fee, 'debit', $wallet, 'Sell Order', 'Order Id No ' . $ord->order_id . ' executed at the price ' . $price . ' for ' . $quantity . ' ' . $coin_token);

        return response()->json([
            'code' => 1,
            'message' => 'Order has been executed successfully'
        ]);
    }

    public function closeOrder(Request $request, $id)
    {
        $mData = MemberDetail::find(session('USER_ID'));
        if (!$mData) {
            session()->flash('failMsg', 'User session expired.');
            session()->flash('failedMsg', 'User session expired.');
            return redirect()->back();
        }
        $memberid = $mData->memberid;

        $ordData = UserOrder::where([
            ['id', $id],
            ['memberid', $memberid]
        ])->first();

        if (!$ordData) {
            session()->flash('failMsg', 'Order not found.');
            session()->flash('failedMsg', 'Order not found.');
            return redirect()->back();
        }

        if ($ordData->status === 'Finished') {
            session()->flash('failMsg', 'Order is already closed.');
            session()->flash('failedMsg', 'Order is already closed.');
            return redirect()->back();
        }

        $quantity = floatval($ordData->quantity);
        $coin_token = $ordData->coin_name;
        $type = $ordData->order_type;

        // Fetch current market price
        $mprice = getMarketPrice($coin_token);
        if ($mprice['code'] == 0) {
            session()->flash('failMsg', 'Server Error. Try again later.');
            session()->flash('failedMsg', 'Server Error. Try again later.');
            return redirect()->back();
        }

        $current_price = floatval($mprice['data']);
        $entry_price = floatval($ordData->price);

        // Profit/loss calculation
        if ($type === 'BUY') {
            $profit_loss = ($current_price - $entry_price) * $quantity;
        } elseif ($type === 'SELL') {
            $profit_loss = ($entry_price - $current_price) * $quantity;
        } else {
            $profit_loss = 0;
        }

        $profit_loss = round($profit_loss, 4);

        // Update order
        $ordData->profit_loss = $profit_loss;
        $ordData->status = 'Finished';
        $ordData->save();

        // Return initial margin + profit/loss to exchange wallet
        $return_amount = $ordData->total_value + $profit_loss;
        if ($return_amount < 0) {
            $return_amount = 0;
        }

        $old_wallet = $mData->exng_wallet;
        $mData->exng_wallet += $return_amount;
        $mData->save();

        walletTransfer($memberid, $return_amount, 'debit', $old_wallet, 'Close Order', 'Order Id ' . $ordData->order_id . ' closed. P&L: $' . $profit_loss . ', Returned: $' . round($return_amount, 4));

        if ($profit_loss < 0) {
            $formattedPL = '-$' . number_format(abs($profit_loss), 4);
            $msg = 'Order has been closed! P&L: ' . $formattedPL;
            session()->flash('failMsg', $msg);
            session()->flash('failedMsg', $msg);
        } else {
            $formattedPL = '+$' . number_format($profit_loss, 4);
            $msg = 'Order has been closed successfully! P&L: ' . $formattedPL;
            session()->flash('sucMsg', $msg);
            session()->flash('successMsg', $msg);
        }
        return redirect()->back();
    }

    public function liveProfitLoss(Request $request)
    {
        $user = MemberDetail::find(session('USER_ID'));
        if (!$user) {
            return response()->json([]);
        }
        $memberid = $user->memberid;

        $crytos = TableCoins::whereIn('prefix', ['BINANCE', 'BINANCEUS'])->pluck('coin')->toArray();

        $cryOrders = UserOrder::where('memberid', $memberid)
            ->where('status', 'Pending')
            ->get(['id', 'coin_name', 'quantity', 'price', 'order_type']);

        $result = [];

        foreach ($cryOrders as $order) {
            $mPrice = getMarketPrice($order->coin_name);
            $currentPrice = ($mPrice['code'] == 1 && $mPrice['data'] > 0)
                ? floatval($mPrice['data'])
                : floatval($order->price);

            $entryPrice = floatval($order->price);
            $quantity = floatval($order->quantity);

            $profitLoss = $order->order_type === 'BUY'
                ? ($currentPrice - $entryPrice) * $quantity
                : ($entryPrice - $currentPrice) * $quantity;

            $result[] = [
                'id' => $order->id,
                'quantity' => $quantity,
                'current_price' => $currentPrice,
                'profit_loss' => round($profitLoss, 4)
            ];
        }

        return response()->json($result);
    }

    public function liveMarketPrice(Request $request)
    {
        $token = $request->query('token', '');
        if (!$token) {
            return response()->json(['code' => 0, 'price' => 0]);
        }
        $mPrice = getMarketPrice($token);
        return response()->json([
            'code' => $mPrice['code'],
            'price' => floatval($mPrice['data'])
        ]);
    }
}

