@extends('layouts.admin')

@section('title')
    الإدارة
@endsection

@section('content-header')
    <h1>نظرة عامة إدارية<small>نظرة سريعة على نظامك.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li class="active">المؤشر</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box
            @if($version->isLatestPanel())
                box-success
            @else
                box-danger
            @endif
        ">
            <div class="box-header with-border">
                <h3 class="box-title">معلومات النظام</h3>
            </div>
            <div class="box-body">
                @if ($version->isLatestPanel())
                    أنت تستخدم إصدار لوحة Pterodactyl <code>{{ config('app.version') }}</code>. لوحتك محدثة!
                @else
                    لوحتك <strong>ليست محدثة!</strong> أحدث إصدار هو <a href="https://github.com/Pterodactyl/Panel/releases/v{{ $version->getPanel() }}" target="_blank"><code>{{ $version->getPanel() }}</code></a> وأنت تستخدم حالياً الإصدار <code>{{ config('app.version') }}</code>. يمكنك العثور على تعليمات حول كيفية تحديث لوحتك <a href="https://pterodactyl.io/panel/1.0/updating.html">هنا</a>.
                @endif
            </div>
        </div>
    </div>
</div>

@endsection