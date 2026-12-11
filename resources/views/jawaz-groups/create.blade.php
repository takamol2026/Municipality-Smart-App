@extends('layouts.main')

@section('title', __('tariffs.group_create'))
@section('page-title', __('tariffs.group_create'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('dashboard.title') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('jawaz-groups.index') }}">{{ __('tariffs.groups') }}</a></li>
    <li class="breadcrumb-item active">{{ __('tariffs.group_create') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('common.create_form') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('jawaz-groups.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-lg-1"></div>
                            <div class="col-lg-10">
                                @include('jawaz-groups.partials.fields')

                                <div class="row">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-10">
                                        <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                                        <a href="{{ route('jawaz-groups.index') }}" class="btn btn-light">{{ __('common.cancel') }}</a>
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
