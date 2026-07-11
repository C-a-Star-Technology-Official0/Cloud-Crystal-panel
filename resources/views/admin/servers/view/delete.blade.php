@extends('layouts.admin')

@section('title')
    الخادم — {{ $server->name }}: حذف
@endsection

@section('content-header')
    <h1>{{ $server->name }}<small>حذف هذا الخادم من اللوحة.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.servers') }}">الخوادم</a></li>
        <li><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->name }}</a></li>
        <li class="active">حذف</li>
    </ol>
@endsection

@section('content')
@include('admin.servers.partials.navigation')
<div class="row">
    <div class="col-md-6">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">حذف الخادم بأمان</h3>
            </div>
            <div class="box-body">
                <p>سيحاول هذا الإجراء حذف الخادم من كل من اللوحة والخفي (الدايمون). إذا أبلغ أي منهما عن خطأ، سيتم إلغاء الإجراء.</p>
                <p class="text-danger small">حذف الخادم هو إجراء لا رجعة فيه. <strong>جميع بيانات الخادم</strong> (بما في ذلك الملفات والمستخدمين) ستتم إزالتها من النظام.</p>
            </div>
            <div class="box-footer">
                <form id="deleteform" action="{{ route('admin.servers.view.delete', $server->id) }}" method="POST">
                    {!! csrf_field() !!}
                    <button id="deletebtn" class="btn btn-danger">حذف هذا الخادم بأمان</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="box box-danger">
            <div class="box-header with-border">
                <h3 class="box-title">حذف الخادم بالقوة</h3>
            </div>
            <div class="box-body">
                <p>سيحاول هذا الإجراء حذف الخادم من كل من اللوحة والخفي (الدايمون). إذا لم يستجب الخفي، أو أبلغ عن خطأ، فسيستمر الحذف.</p>
                <p class="text-danger small">حذف الخادم هو إجراء لا رجعة فيه. <strong>جميع بيانات الخادم</strong> (بما في ذلك الملفات والمستخدمين) ستتم إزالتها من النظام. قد تترك هذه الطريقة ملفات معلقة على الخفي إذا أبلغ عن خطأ.</p>
            </div>
            <div class="box-footer">
                <form id="forcedeleteform" action="{{ route('admin.servers.view.delete', $server->id) }}" method="POST">
                    {!! csrf_field() !!}
                    <input type="hidden" name="force_delete" value="1" />
                    <button id="forcedeletebtn" class="btn btn-danger">حذف هذا الخادم قسراً</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
    $('#deletebtn').click(function (event) {
        event.preventDefault();
        swal({
            title: '',
            type: 'warning',
            text: 'هل أنت متأكد أنك تريد حذف هذا الخادم؟ لا رجعة فيه، ستتم إزالة جميع البيانات فوراً.',
            showCancelButton: true,
            confirmButtonText: 'حذف',
            confirmButtonColor: '#d9534f',
            closeOnConfirm: false
        }, function () {
            $('#deleteform').submit()
        });
    });

    $('#forcedeletebtn').click(function (event) {
        event.preventDefault();
        swal({
            title: '',
            type: 'warning',
            text: 'هل أنت متأكد أنك تريد حذف هذا الخادم؟ لا رجعة فيه، ستتم إزالة جميع البيانات فوراً.',
            showCancelButton: true,
            confirmButtonText: 'حذف',
            confirmButtonColor: '#d9534f',
            closeOnConfirm: false
        }, function () {
            $('#forcedeleteform').submit()
        });
    });
    </script>
@endsection