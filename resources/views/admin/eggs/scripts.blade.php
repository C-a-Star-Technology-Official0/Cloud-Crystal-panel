@extends('layouts.admin')

@section('title')
    الأعشاش &rarr; البيضة: {{ $egg->name }} &rarr; سكريبت التثبيت
@endsection

@section('content-header')
    <h1>{{ $egg->name }}<small>إدارة سكريبت التثبيت لهذه البيضة.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.nests') }}">الأعشاش</a></li>
        <li><a href="{{ route('admin.nests.view', $egg->nest->id) }}">{{ $egg->nest->name }}</a></li>
        <li><a href="{{ route('admin.nests.egg.view', $egg->id) }}">{{ $egg->name }}</a></li>
        <li class="active">{{ $egg->name }}</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="nav-tabs-custom nav-tabs-floating">
            <ul class="nav nav-tabs">
                <li><a href="{{ route('admin.nests.egg.view', $egg->id) }}">التكوين</a></li>
                <li><a href="{{ route('admin.nests.egg.variables', $egg->id) }}">المتغيرات</a></li>
                <li class="active"><a href="{{ route('admin.nests.egg.scripts', $egg->id) }}">سكريبت التثبيت</a></li>
            </ul>
        </div>
    </div>
</div>
<form action="{{ route('admin.nests.egg.scripts', $egg->id) }}" method="POST">
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">سكريبت التثبيت</h3>
                </div>
                @if(! is_null($egg->copyFrom))
                    <div class="box-body">
                        <div class="callout callout-warning no-margin">
                            خيار الخدمة هذا ينسخ سكريبتات التثبيت وخيارات الحاوية من <a href="{{ route('admin.nests.egg.view', $egg->copyFrom->id) }}">{{ $egg->copyFrom->name }}</a>. أي تغييرات تجريها على هذا السكريبت لن يتم تطبيقها ما لم تختر "لا شيء" من المربع المنسدل أدناه.
                        </div>
                    </div>
                @endif
                <div class="box-body no-padding">
                    <div id="editor_install"style="height:300px">{{ $egg->script_install }}</div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-sm-4">
                            <label class="control-label">نسخ السكريبت من</label>
                            <select id="pCopyScriptFrom" name="copy_script_from">
                                <option value="">لا شيء</option>
                                @foreach($copyFromOptions as $opt)
                                    <option value="{{ $opt->id }}" {{ $egg->copy_script_from !== $opt->id ?: 'selected' }}>{{ $opt->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-muted small">إذا تم التحديد، سيتم تجاهل السكريبت أعلاه وسيتم استخدام السكريبت من الخيار المحدد بدلاً منه.</p>
                        </div>
                        <div class="form-group col-sm-4">
                            <label class="control-label">حاوية السكريبت</label>
                            <input type="text" name="script_container" class="form-control" value="{{ $egg->script_container }}" />
                            <p class="text-muted small">حاوية Docker التي سيتم استخدامها عند تشغيل هذا السكريبت للخادم.</p>
                        </div>
                        <div class="form-group col-sm-4">
                            <label class="control-label">أمر نقطة الدخول للسكريبت</label>
                            <input type="text" name="script_entry" class="form-control" value="{{ $egg->script_entry }}" />
                            <p class="text-muted small">أمر نقطة الدخول الذي سيتم استخدامه لهذا السكريبت.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 text-muted">
                            تعتمد خيارات الخدمة التالية على هذا السكريبت:
                            @if(count($relyOnScript) > 0)
                                @foreach($relyOnScript as $rely)
                                    <a href="{{ route('admin.nests.egg.view', $rely->id) }}">
                                        <code>{{ $rely->name }}</code>@if(!$loop->last),&nbsp;@endif
                                    </a>
                                @endforeach
                            @else
                                <em>لا شيء</em>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <textarea name="script_install" class="hidden"></textarea>
                    <button type="submit" name="_method" value="PATCH" class="btn btn-primary btn-sm pull-right">حفظ</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    {!! Theme::js('vendor/ace/ace.js') !!}
    {!! Theme::js('vendor/ace/ext-modelist.js') !!}
    <script>
    $(document).ready(function () {
        $('#pCopyScriptFrom').select2();

        const InstallEditor = ace.edit('editor_install');
        const Modelist = ace.require('ace/ext/modelist')

        InstallEditor.setTheme('ace/theme/chrome');
        InstallEditor.getSession().setMode('ace/mode/sh');
        InstallEditor.getSession().setUseWrapMode(true);
        InstallEditor.setShowPrintMargin(false);

        $('form').on('submit', function (e) {
            $('textarea[name="script_install"]').val(InstallEditor.getValue());
        });
    });
    </script>

@endsection