@extends('layouts.main')

@section('title', __('tariffs.trade_edit'))
@section('page-title', __('tariffs.trade_edit'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('jawaz-trades.index') }}">{{ __('tariffs.trades') }}</a></li>
    <li class="breadcrumb-item active">{{ __('tariffs.trade_edit') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('common.edit_form') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('jawaz-trades.update', $trade) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-lg-1"></div>
                            <div class="col-lg-10">
                                @include('jawaz-trades.partials.fields')

                                <div class="row">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-10">
                                        <button type="submit" class="btn btn-primary">{{ __('common.edit') }}</button>
                                        <a href="{{ route('jawaz-trades.index') }}" class="btn btn-light">{{ __('common.cancel') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
