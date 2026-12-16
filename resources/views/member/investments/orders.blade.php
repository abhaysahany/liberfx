@extends('member.layouts.main')
@section('title', 'Orders')
@section('container')

    <!--**********************************
        Content body start
    ***********************************-->
    <div class="content-body orders-page">
        <div class="container-fluid">
            <!-- Alert Messages -->
            @if (session()->has('successMsg') || session()->has('sucMsg'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('successMsg') ?? session('sucMsg') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session()->has('failedMsg') || session()->has('failMsg'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('failedMsg') ?? session('failMsg') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="card orders-main-card">
                        <div class="card-header">
                            <h4 class="card-title orders-title">Orders & Positions</h4>
                        </div>
                        <div class="card-body orders-table-wrap">
                            <div class="basic-form">
                                <ul class="nav nav-pills justify-content-center mb-4 light orders-pills">
                                    <li class="nav-item">
                                        <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab"
                                            aria-expanded="false">Open Positions ({{ count($open_data) }})</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#navpills-2" class="nav-link" data-bs-toggle="tab"
                                            aria-expanded="false">Closed Orders ({{ count($finish_data) }})</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <!-- TAB 1: OPEN ORDERS -->
                                    <div id="navpills-1" class="tab-pane active">
                                        <div class="table-responsive">
                                            <table id="example3" class="display min-w850">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Order Date</th>
                                                        <th>Type</th>
                                                        <th>Order Id</th>
                                                        <th>Coins</th>
                                                        <th>Quantity</th>
                                                        <th>Entry Price</th>
                                                        <th>Total Value</th>
                                                        <th>Live P&L</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $i = 1;
                                                    @endphp
                                                    @foreach ($open_data as $op_data)
                                                        <tr>
                                                            <td>{{ $i }}</td>
                                                            <td>{{ $op_data['order_time'] }}</td>
                                                            <td>
                                                                @if ($op_data['order_type'] == 'BUY')
                                                                    <span class="badge bg-success px-2 py-1">{{ $op_data['order_type'] }}</span>
                                                                @else
                                                                    <span class="badge bg-danger px-2 py-1">{{ $op_data['order_type'] }}</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $op_data['order_id'] }}</td>
                                                            <td>{{ $op_data['coin_name'] }}</td>
                                                            <td>{{ $op_data['quantity'] }}</td>
                                                            <td>${{ number_format($op_data['price'], 4) }}</td>
                                                            <td>${{ number_format($op_data['total_value'], 4) }}</td>
                                                            <td class="profit-cell" data-order-id="{{ $op_data['id'] }}">
                                                                <span class="profit-loss-value text-primary fw-bold">$0.0000</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-warning text-dark p-2">{{ $op_data['status'] }}</span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ url('member/close-order/' . $op_data['id']) }}"
                                                                    class="btn btn-danger btn-sm py-1 px-3"
                                                                    style="border-radius: 20px; font-weight:600;"
                                                                    onclick="return confirm('Are you sure you want to close this position?');">
                                                                    Close Order
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        @php
                                                            $i++;
                                                        @endphp
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- TAB 2: CLOSED ORDERS -->
                                    <div id="navpills-2" class="tab-pane">
                                        <div class="table-responsive">
                                            <table id="example4" class="display min-w850">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Order Date</th>
                                                        <th>Type</th>
                                                        <th>Order Id</th>
                                                        <th>Coins</th>
                                                        <th>Quantity</th>
                                                        <th>Entry Price</th>
                                                        <th>Total Value</th>
                                                        <th>Realized P&L</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $i = 1;
                                                    @endphp
                                                    @foreach ($finish_data as $op_data)
                                                        <tr>
                                                            <td>{{ $i }}</td>
                                                            <td>{{ $op_data['order_time'] }}</td>
                                                            <td>
                                                                @if ($op_data['order_type'] == 'BUY')
                                                                    <span class="badge bg-success px-2 py-1">{{ $op_data['order_type'] }}</span>
                                                                @else
                                                                    <span class="badge bg-danger px-2 py-1">{{ $op_data['order_type'] }}</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $op_data['order_id'] }}</td>
                                                            <td>{{ $op_data['coin_name'] }}</td>
                                                            <td>{{ $op_data['quantity'] }}</td>
                                                            <td>${{ number_format($op_data['price'], 4) }}</td>
                                                            <td>${{ number_format($op_data['total_value'], 4) }}</td>
                                                            <td>
                                                                @php
                                                                    $pl = floatval($op_data['profit_loss'] ?? 0);
                                                                @endphp
                                                                @if ($pl > 0)
                                                                    <span class="badge bg-success py-1 px-2">+${{ number_format($pl, 4) }}</span>
                                                                @elseif ($pl < 0)
                                                                    <span class="badge bg-danger py-1 px-2">-${{ number_format(abs($pl), 4) }}</span>
                                                                @else
                                                                    <span class="badge bg-secondary py-1 px-2">$0.0000</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-secondary p-2">{{ $op_data['status'] }}</span>
                                                            </td>
                                                        </tr>
                                                        @php
                                                            $i++;
                                                        @endphp
                                                    @endforeach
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
        </div>
    </div>
    <!--**********************************
        Content body end
    ***********************************-->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        function fetchLiveProfitLoss() {
            $.ajax({
                url: "{{ url('/member/order-profit-loss-live') }}",
                method: 'GET',
                success: function(data) {
                    if (Array.isArray(data)) {
                        data.forEach(function(order) {
                            var profitCell = $('.profit-cell[data-order-id="' + order.id + '"] .profit-loss-value');
                            if (profitCell.length) {
                                const profitLoss = parseFloat(order.profit_loss);
                                const formattedPL = (profitLoss > 0 ? '+' : (profitLoss < 0 ? '-' : '')) + '$' + Math.abs(profitLoss).toFixed(4);
                                profitCell.text(formattedPL);

                                profitCell.removeClass('text-success text-danger text-primary');
                                if (profitLoss > 0) {
                                    profitCell.addClass('text-success');
                                } else if (profitLoss < 0) {
                                    profitCell.addClass('text-danger');
                                } else {
                                    profitCell.addClass('text-primary');
                                }
                            }
                        });
                    }
                },
                error: function(err) {
                    // silently handle network/polling errors
                }
            });
        }

        $(document).ready(function() {
            // Adjust DataTables column width when switching tabs
            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                if ($.fn.dataTable) {
                    $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
                }
            });

            if ($('.profit-cell').length > 0) {
                fetchLiveProfitLoss();
                setInterval(fetchLiveProfitLoss, 8000);
            }
        });
    </script>
@endsection
