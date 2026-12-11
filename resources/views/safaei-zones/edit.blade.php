@extends('layouts.main')

@section('title', __('tariffs.zone_edit'))
@section('page-title', __('tariffs.zone_edit'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('safaei-zones.index') }}">{{ __('tariffs.zones') }}</a></li>
    <li class="breadcrumb-item active">{{ __('tariffs.zone_edit') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('common.edit_form') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('safaei-zones.update', $zone) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-lg-1"></div>
                            <div class="col-lg-10">
                                @include('safaei-zones.partials.fields')

                                <div class="row">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-10">
                                        <button type="submit" class="btn btn-primary">{{ __('common.edit') }}</button>
                                        <a href="{{ route('safaei-zones.index') }}" class="btn btn-light">{{ __('common.cancel') }}</a>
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
