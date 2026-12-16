@extends('member.layouts.main')
@section('title', 'Level Directs')
@section('container')

    <!--**********************************
                                                    Content body start
                                                ***********************************-->
    <div class="content-body">
        <div class="container-fluid">
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">List Of Level Direct Members</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example3" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Level No</th>
                                                <th>Total Members</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($lvl = 1; $lvl <= ($maxLevel ?? 20); $lvl++)
                                                @php
                                                    $mod100 = $lvl % 100;
                                                    if ($mod100 >= 11 && $mod100 <= 13) {
                                                        $suffix = 'th';
                                                    } elseif ($lvl % 10 === 1) {
                                                        $suffix = 'st';
                                                    } elseif ($lvl % 10 === 2) {
                                                        $suffix = 'nd';
                                                    } elseif ($lvl % 10 === 3) {
                                                        $suffix = 'rd';
                                                    } else {
                                                        $suffix = 'th';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>{{ $lvl }}</td>
                                                    <td>{{ __($lvl . $suffix . ' Level') }}</td>
                                                    <td>
                                                        <div class="badge badge-pill bg-success ">
                                                            {{ totalsingleLevel($data['memberid'], $lvl) }}</div>
                                                    </td>
                                                    <td><a class="btn btn-primary"
                                                            href="{{ url('member/level-members-details') }}/{{ $lvl }}">View</a>
                                                    </td>
                                                </tr>
                                            @endfor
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
    <!--**********************************
                                                    Content body end
                                                ***********************************-->
@endsection
