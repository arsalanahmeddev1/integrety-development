@extends('layouts.user.app')
@section('title', 'Received Bids')
@section('content')
<section class="content-header">
    <h1 style="color:#c98900 !important; font-weight: 700;">Received Bids</h1>
    </section>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Bids on My Jobs</h3>
                </div>
                <div class="box-body">
                    {{-- <div class="row" style="margin-bottom:12px;">
                        <div class="col-md-12">
                            <a href="{{ route('user.received-bids') }}" class="btn btn-default btn-sm {{ empty($status) ? 'active' : '' }}">All</a>
                            <a href="{{ route('user.received-bids', ['status' => 'pending']) }}" class="btn btn-warning btn-sm {{ ($status ?? '') === 'pending' ? 'active' : '' }}">Pending</a>
                            <a href="{{ route('user.received-bids', ['status' => 'accepted']) }}" class="btn btn-success btn-sm {{ ($status ?? '') === 'accepted' ? 'active' : '' }}">Accepted</a>
                            <a href="{{ route('user.received-bids', ['status' => 'rejected']) }}" class="btn btn-danger btn-sm {{ ($status ?? '') === 'rejected' ? 'active' : '' }}">Rejected</a>
                        </div>
                    </div> --}}

                    @if($bids->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Electrician</th>
                                        <th>Bid Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bids as $bid)
                                        <tr>
                                            <td>{{ $bid->jobPost->name ?? 'N/A' }}</td>
                                            <td>{{ $bid->electrician->name ?? 'N/A' }} {{ $bid->electrician->last_name ?? 'N/A' }}</td>
                                            <td>${{ number_format($bid->bid_amount, 2) }}</td>
                                            <td>
                                                <span class="label label-{{ $bid->status == 'accepted' ? 'success' : ($bid->status == 'pending' ? 'warning' : ($bid->status == 'rejected' ? 'danger' : 'success')) }}">
                                                    {{ ucfirst($bid->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $bid->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('jobpost.job-post-bids', $bid->job_post_id) }}" class="btn btn-info btn-sm">
                                                    <i class="fa fa-eye"></i> View Job
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">{{ $bids->appends(request()->query())->links() }}</div>
                    @else
                        <div class="text-center">
                            <h3>No {{ $status }} bids</h3>
                            <p>You don't have bids in this state yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


