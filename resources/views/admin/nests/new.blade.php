@extends('layouts.admin')

@section('title')
    عش جديد
@endsection

@section('content-header')
    <h1>عش جديد<small>تكوين عش جديد لنشره على جميع العقد.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.nests') }}">الأعشاش</a></li>
        <li class="active">جديد</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.nests.new') }}" method="POST">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">عش جديد</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label class="control-label">الاسم</label>
                        <div>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" />
                            <p class="text-muted"><small>يجب أن يكون هذا اسماً وصفياً للفئة يشمل جميع البيضات داخل العش.</small></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label">الوصف</label>
                        <div>
                            <textarea name="description" class="form-control" rows="6">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-primary pull-right">حفظ</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection