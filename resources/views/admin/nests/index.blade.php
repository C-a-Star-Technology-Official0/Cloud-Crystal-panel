@extends('layouts.admin')

@section('title')
    الأعشاش
@endsection

@section('content-header')
    <h1>الأعشاش<small>جميع الأعشاش المتوفرة حالياً على هذا النظام.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li class="active">الأعشاش</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="alert alert-danger">
            البيضات هي ميزة قوية في لوحة Pterodactyl تتيح مرونة وتكويناً كبيرين. يرجى ملاحظة أنه على الرغم من قوتها، فإن تعديل البيضة بشكل خاطئ يمكن أن يعطل خوادمك بسهولة ويسبب مشاكل أكثر. يرجى تجنب تعديل البيضات الافتراضية الخاصة بنا — تلك المقدمة من <code>support@pterodactyl.io</code> — إلا إذا كنت متأكداً تماماً مما تفعله.
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">الأعشاش المهيأة</h3>
                <div class="box-tools">
                    <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#importServiceOptionModal" role="button"><i class="fa fa-upload"></i> استيراد بيضة</a>
                    <a href="{{ route('admin.nests.new') }}" class="btn btn-primary btn-sm">إنشاء جديد</a>
                </div>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <tr>
                        <th>المعرف</th>
                        <th>الاسم</th>
                        <th>الوصف</th>
                        <th class="text-center">البيضات</th>
                        <th class="text-center">الخوادم</th>
                    </tr>
                    @foreach($nests as $nest)
                        <tr>
                            <td class="middle"><code>{{ $nest->id }}</code></td>
                            <td class="middle"><a href="{{ route('admin.nests.view', $nest->id) }}" data-toggle="tooltip" data-placement="right" title="{{ $nest->author }}">{{ $nest->name }}</a></td>
                            <td class="col-xs-6 middle">{{ $nest->description }}</td>
                            <td class="text-center middle">{{ $nest->eggs_count }}</td>
                            <td class="text-center middle">{{ $nest->servers_count }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" tabindex="-1" role="dialog" id="importServiceOptionModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">استيراد بيضة</h4>
            </div>
            <form action="{{ route('admin.nests.egg.import') }}" enctype="multipart/form-data" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label" for="pImportFile">ملف البيضة <span class="field-required"></span></label>
                        <div>
                            <input id="pImportFile" type="file" name="import_file" class="form-control" accept="application/json" />
                            <p class="small text-muted">حدد ملف <code>.json</code> للبيضة الجديدة التي ترغب في استيرادها.</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="pImportToNest">العش المرتبط <span class="field-required"></span></label>
                        <div>
                            <select id="pImportToNest" name="import_to_nest">
                                @foreach($nests as $nest)
                                   <option value="{{ $nest->id }}">{{ $nest->name }} &lt;{{ $nest->author }}&gt;</option>
                                @endforeach
                            </select>
                            <p class="small text-muted">حدد العش الذي سترتبط به هذه البيضة من القائمة المنسدلة. إذا كنت ترغب في ربطها بعش جديد، ستحتاج إلى إنشاء ذلك العش قبل المتابعة.</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    {{ csrf_field() }}
                    <button type="button" class="btn btn-default" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">استيراد</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $(document).ready(function() {
            $('#pImportToNest').select2();
        });
    </script>
@endsection