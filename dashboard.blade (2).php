<?php
<div class="card-body">
    <h5 class="card-title">@lang('Sales Statistics')</h5>
    <div class="row g-0">
        <div class="col-xl-3 col-sm-6">
            <div class="p-3 border-card h-100">
                <small class="text-muted">@lang('Total Sales')</small>
                <h6>{{ showAmount($salesStats['total_sales']) }}</h6>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="p-3 border-card h-100">
                <small class="text-muted">@lang('Pending Payments')</small>
                <h6>{{ showAmount($salesStats['pending_payment']) }}</h6>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="p-3 border-card h-100">
                <small class="text-muted">@lang('Rejected Orders')</small>
                <h6>{{ $salesStats['rejected_orders'] }}</h6>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="p-3 border-card h-100">
                <small class="text-muted">@lang('Total Commission')</small>
                <h5>{{ showAmount($salesStats['total_commission']) }}</h5>
            </div>
        </div>
    </div>
</div>