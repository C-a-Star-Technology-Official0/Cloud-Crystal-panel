@extends('layouts.admin')

@section('title')
    الخادم — {{ $server->name }}: قواعد البيانات
@endsection

@section('content-header')
    <h1>{{ $server->name }}<small>إدارة قواعد بيانات الخادم.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.servers') }}">الخوادم</a></li>
        <li><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->name }}</a></li>
        <li class="active">قواعد البيانات</li>
    </ol>
@endsection

@section('content')
@include('admin.servers.partials.navigation')
<div class="row">
    <div class="col-sm-7">
        <div class="alert alert-info">
            يمكن عرض كلمات مرور قواعد البيانات عند <a href="/server/{{ $server->uuidShort }}/databases">زيارة هذا الخادم</a> على الواجهة الأمامية.
        </div>
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">قواعد البيانات النشطة</h3>
            </div>
            <div class="box-body table-responsible no-padding">
                <table class="table table-hover">
                    <tr>
                        <th>قاعدة البيانات</th>
                        <th>اسم المستخدم</th>
                        <th>الاتصالات من</th>
                        <th>المضيف</th>
                        <th>الحد الأقصى للاتصالات</th>
                        <th></th>
                    </tr>
                    @foreach($server->databases as $database)
                        <tr>
                            <td>{{ $database->database }}</td>
                            <td>{{ $database->username }}</td>
                            <td>{{ $database->remote }}</td>
                            <td><code>{{ $database->host->host }}:{{ $database->host->port }}</code></td>
                            @if($database->max_connections != null)
                                <td>{{ $database->max_connections }}</td>
                            @else
                                <td>غير محدود</td>
                            @endif
                            <td class="text-center">
                                <button data-action="reset-password" data-id="{{ $database->id }}" class="btn btn-xs btn-primary"><i class="fa fa-refresh"></i></button>
                                <button data-action="remove" data-id="{{ $database->id }}" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <div class="col-sm-5">
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">إنشاء قاعدة بيانات جديدة</h3>
            </div>
            <form action="{{ route('admin.servers.view.database', $server->id) }}" method="POST">
                <div class="box-body">
                    <div class="form-group">
                        <label for="pDatabaseHostId" class="control-label">مضيف قاعدة البيانات</label>
                        <select id="pDatabaseHostId" name="database_host_id" class="form-control">
                            @foreach($hosts as $host)
                                <option value="{{ $host->id }}">{{ $host->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-muted small">حدد خادم مضيف قاعدة البيانات الذي يجب إنشاء قاعدة البيانات هذه عليه.</p>
                    </div>
                    <div class="form-group">
                        <label for="pDatabaseName" class="control-label">قاعدة البيانات</label>
                        <div class="input-group">
                            <span class="input-group-addon">s{{ $server->id }}_</span>
                            <input id="pDatabaseName" type="text" name="database" class="form-control" placeholder="قاعدة بيانات" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="pRemote" class="control-label">الاتصالات</label>
                        <input id="pRemote" type="text" name="remote" class="form-control" value="%" />
                        <p class="text-muted small">يجب أن يعكس هذا عنوان IP الذي يُسمح بالاتصالات منه. يستخدم تدوين MySQL القياسي. إذا كنت غير متأكد، اتركه كـ <code>%</code>.</p>
                    </div>
                    <div class="form-group">
                        <label for="pmax_connections" class="control-label">الاتصالات المتزامنة</label>
                        <input id="pmax_connections" type="text" name="max_connections" class="form-control"/>
                        <p class="text-muted small">يجب أن يعكس هذا العدد الأقصى من الاتصالات المتزامنة من هذا المستخدم إلى قاعدة البيانات. اتركه فارغاً لغير محدود.</p>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <p class="text-muted small no-margin">سيتم إنشاء اسم مستخدم وكلمة مرور لقاعدة البيانات هذه بشكل عشوائي بعد إرسال النموذج.</p>
                    <input type="submit" class="btn btn-sm btn-success pull-right" value="إنشاء قاعدة بيانات" />
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
    $('#pDatabaseHost').select2();
    $('[data-action="remove"]').click(function (event) {
        event.preventDefault();
        var self = $(this);
        swal({
            title: '',
            type: 'warning',
            text: 'هل أنت متأكد أنك تريد حذف قاعدة البيانات هذه؟ لا رجعة فيه، ستتم إزالة جميع البيانات فوراً.',
            showCancelButton: true,
            confirmButtonText: 'حذف',
            confirmButtonColor: '#d9534f',
            closeOnConfirm: false,
            showLoaderOnConfirm: true,
        }, function () {
            $.ajax({
                method: 'DELETE',
                url: '/admin/servers/view/{{ $server->id }}/database/' + self.data('id') + '/delete',
                headers: { 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') },
            }).done(function () {
                self.parent().parent().slideUp();
                swal.close();
            }).fail(function (jqXHR) {
                console.error(jqXHR);
                swal({
                    type: 'error',
                    title: 'عذراً!',
                    text: (typeof jqXHR.responseJSON.error !== 'undefined') ? jqXHR.responseJSON.error : 'حدث خطأ أثناء معالجة هذا الطلب.'
                });
            });
        });
    });
    $('[data-action="reset-password"]').click(function (e) {
        e.preventDefault();
        var block = $(this);
        $(this).addClass('disabled').find('i').addClass('fa-spin');
        $.ajax({
            type: 'PATCH',
            url: '/admin/servers/view/{{ $server->id }}/database',
            headers: { 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') },
            data: { database: $(this).data('id') },
        }).done(function (data) {
            swal({
                type: 'success',
                title: '',
                text: 'تم إعادة تعيين كلمة المرور لقاعدة البيانات هذه.',
            });
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error(jqXHR);
            var error = 'حدث خطأ أثناء محاولة معالجة هذا الطلب.';
            if (typeof jqXHR.responseJSON !== 'undefined' && typeof jqXHR.responseJSON.error !== 'undefined') {
                error = jqXHR.responseJSON.error;
            }
            swal({
                type: 'error',
                title: 'عذراً!',
                text: error
            });
        }).always(function () {
            block.removeClass('disabled').find('i').removeClass('fa-spin');
        });
    });
    </script>
@endsection