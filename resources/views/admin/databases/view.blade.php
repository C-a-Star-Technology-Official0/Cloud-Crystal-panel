@extends('layouts.admin')

@section('title')
    مضيفو قواعد البيانات &rarr; عرض &rarr; {{ $host->name }}
@endsection

@section('content-header')
    <h1>{{ $host->name }}<small>عرض قواعد البيانات المرتبطة وتفاصيل مضيف قاعدة البيانات هذا.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.databases') }}">مضيفو قواعد البيانات</a></li>
        <li class="active">{{ $host->name }}</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.databases.view', $host->id) }}" method="POST">
    <div class="row">
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">تفاصيل المضيف</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label for="pName" class="form-label">الاسم</label>
                        <input type="text" id="pName" name="name" class="form-control" value="{{ old('name', $host->name) }}" />
                    </div>
                    <div class="form-group">
                        <label for="pHost" class="form-label">المضيف</label>
                        <input type="text" id="pHost" name="host" class="form-control" value="{{ old('host', $host->host) }}" />
                        <p class="text-muted small">عنوان IP أو FQDN الذي يجب استخدامه عند محاولة الاتصال بمضيف MySQL هذا <em>من اللوحة</em> لإضافة قواعد بيانات جديدة.</p>
                    </div>
                    <div class="form-group">
                        <label for="pPort" class="form-label">المنفذ</label>
                        <input type="text" id="pPort" name="port" class="form-control" value="{{ old('port', $host->port) }}" />
                        <p class="text-muted small">المنفذ الذي يعمل عليه MySQL لهذا المضيف.</p>
                    </div>
                    <div class="form-group">
                        <label for="pNodeId" class="form-label">العقدة المرتبطة</label>
                        <select name="node_id" id="pNodeId" class="form-control">
                            <option value="">لا شيء</option>
                            @foreach($locations as $location)
                                <optgroup label="{{ $location->short }}">
                                    @foreach($location->nodes as $node)
                                        <option value="{{ $node->id }}" {{ $host->node_id !== $node->id ?: 'selected' }}>{{ $node->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <p class="text-muted small">هذا الإعداد لا يفعل شيئاً سوى تعيين مضيف قاعدة البيانات هذا كافتراضي عند إضافة قاعدة بيانات إلى خادم على العقدة المحددة.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">تفاصيل المستخدم</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label for="pUsername" class="form-label">اسم المستخدم</label>
                        <input type="text" name="username" id="pUsername" class="form-control" value="{{ old('username', $host->username) }}" />
                        <p class="text-muted small">اسم المستخدم لحساب لديه صلاحيات كافية لإنشاء مستخدمين وقواعد بيانات جديدة على النظام.</p>
                    </div>
                    <div class="form-group">
                        <label for="pPassword" class="form-label">كلمة المرور</label>
                        <input type="password" name="password" id="pPassword" class="form-control" />
                        <p class="text-muted small">كلمة المرور للحساب المحدد. اتركه فارغاً للاستمرار في استخدام كلمة المرور المعينة.</p>
                    </div>
                    <hr />
                    <p class="text-danger small text-left">يجب أن يكون للحساب المحدد لمضيف قاعدة البيانات هذا صلاحية <code>WITH GRANT OPTION</code>. إذا لم يكن للحساب المحدد هذه الصلاحية، ستفشل طلبات إنشاء قواعد البيانات. <strong>لا تستخدم نفس بيانات اعتماد الحساب لـ MySQL التي استخدمتها لهذه اللوحة.</strong></p>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button name="_method" value="PATCH" class="btn btn-sm btn-primary pull-right">حفظ</button>
                    <button name="_method" value="DELETE" class="btn btn-sm btn-danger pull-left muted muted-hover"><i class="fa fa-trash-o"></i></button>
                </div>
            </div>
        </div>
    </div>
</form>
<div class="row">
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">قواعد البيانات</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <tr>
                        <th>الخادم</th>
                        <th>اسم قاعدة البيانات</th>
                        <th>اسم المستخدم</th>
                        <th>الاتصالات من</th>
                        <th>الحد الأقصى للاتصالات</th>
                        <th></th>
                    </tr>
                    @foreach($databases as $database)
                        <tr>
                            <td class="middle"><a href="{{ route('admin.servers.view', $database->getRelation('server')->id) }}">{{ $database->getRelation('server')->name }}</a></td>
                            <td class="middle">{{ $database->database }}</td>
                            <td class="middle">{{ $database->username }}</td>
                            <td class="middle">{{ $database->remote }}</td>
                            @if($database->max_connections != null)
                                <td class="middle">{{ $database->max_connections }}</td>
                            @else
                                <td class="middle">غير محدود</td>
                            @endif
                            <td class="text-center">
                                <a href="{{ route('admin.servers.view.database', $database->getRelation('server')->id) }}">
                                    <button class="btn btn-xs btn-primary">إدارة</button>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
            @if($databases->hasPages())
                <div class="box-footer with-border">
                    <div class="col-md-12 text-center">{!! $databases->render() !!}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('#pNodeId').select2();
    </script>
@endsection