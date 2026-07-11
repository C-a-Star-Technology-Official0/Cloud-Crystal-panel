@extends('layouts.admin')

@section('title')
    الوصلات
@endsection

@section('content-header')
    <h1>الوصلات<small>تكوين وإدارة نقاط الوصل الإضافية للخوادم.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li class="active">الوصلات</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">قائمة الوصلات</h3>

                    <div class="box-tools">
                        <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#newMountModal">إنشاء جديد</button>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>المعرف</th>
                                <th>الاسم</th>
                                <th>المصدر</th>
                                <th>الهدف</th>
                                <th class="text-center">البيضات</th>
                                <th class="text-center">العقد</th>
                                <th class="text-center">الخوادم</th>
                            </tr>

                            @foreach ($mounts as $mount)
                                <tr>
                                    <td><code>{{ $mount->id }}</code></td>
                                    <td><a href="{{ route('admin.mounts.view', $mount->id) }}">{{ $mount->name }}</a></td>
                                    <td><code>{{ $mount->source }}</code></td>
                                    <td><code>{{ $mount->target }}</code></td>
                                    <td class="text-center">{{ $mount->eggs_count }}</td>
                                    <td class="text-center">{{ $mount->nodes_count }}</td>
                                    <td class="text-center">{{ $mount->servers_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="newMountModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.mounts') }}" method="POST">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق">
                            <span aria-hidden="true" style="color: #FFFFFF">&times;</span>
                        </button>

                        <h4 class="modal-title">إنشاء وصلة</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label for="pName" class="form-label">الاسم</label>
                                <input type="text" id="pName" name="name" class="form-control" />
                                <p class="text-muted small">اسم فريد يستخدم لفصل هذه الوصلة عن غيرها.</p>
                            </div>

                            <div class="col-md-12">
                                <label for="pDescription" class="form-label">الوصف</label>
                                <textarea id="pDescription" name="description" class="form-control" rows="4"></textarea>
                                <p class="text-muted small">وصف أطول لهذه الوصلة، يجب أن يكون أقل من 191 حرفاً.</p>
                            </div>

                            <div class="col-md-6">
                                <label for="pSource" class="form-label">المصدر</label>
                                <input type="text" id="pSource" name="source" class="form-control" />
                                <p class="text-muted small">مسار الملف على النظام المضيف لتثبيته في الحاوية.</p>
                            </div>

                            <div class="col-md-6">
                                <label for="pTarget" class="form-label">الهدف</label>
                                <input type="text" id="pTarget" name="target" class="form-control" />
                                <p class="text-muted small">المكان الذي ستكون فيه الوصلة قابلة للوصول داخل الحاوية.</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">للقراءة فقط</label>

                                <div>
                                    <div class="radio radio-success radio-inline">
                                        <input type="radio" id="pReadOnlyFalse" name="read_only" value="0" checked>
                                        <label for="pReadOnlyFalse">خطأ</label>
                                    </div>

                                    <div class="radio radio-warning radio-inline">
                                        <input type="radio" id="pReadOnly" name="read_only" value="1">
                                        <label for="pReadOnly">صحيح</label>
                                    </div>
                                </div>

                                <p class="text-muted small">هل الوصلة للقراءة فقط داخل الحاوية؟</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">قابلة للتركيب من قبل المستخدم</label>

                                <div>
                                    <div class="radio radio-success radio-inline">
                                        <input type="radio" id="pUserMountableFalse" name="user_mountable" value="0" checked>
                                        <label for="pUserMountableFalse">خطأ</label>
                                    </div>

                                    <div class="radio radio-warning radio-inline">
                                        <input type="radio" id="pUserMountable" name="user_mountable" value="1">
                                        <label for="pUserMountable">صحيح</label>
                                    </div>
                                </div>

                                <p class="text-muted small">هل يجب أن يتمكن المستخدمون من تركيب هذا بأنفسهم؟</p>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        {!! csrf_field() !!}
                        <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success btn-sm">إنشاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection