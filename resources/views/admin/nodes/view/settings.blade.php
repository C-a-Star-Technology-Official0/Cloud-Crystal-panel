@extends('layouts.admin')

@section('title')
    {{ $node->name }}: الإعدادات
@endsection

@section('content-header')
    <h1>{{ $node->name }}<small>تكوين إعدادات العقدة الخاصة بك.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.nodes') }}">العقد</a></li>
        <li><a href="{{ route('admin.nodes.view', $node->id) }}">{{ $node->name }}</a></li>
        <li class="active">الإعدادات</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="nav-tabs-custom nav-tabs-floating">
            <ul class="nav nav-tabs">
                <li><a href="{{ route('admin.nodes.view', $node->id) }}">نبذة</a></li>
                <li class="active"><a href="{{ route('admin.nodes.view.settings', $node->id) }}">الإعدادات</a></li>
                <li><a href="{{ route('admin.nodes.view.configuration', $node->id) }}">التكوين</a></li>
                <li><a href="{{ route('admin.nodes.view.allocation', $node->id) }}">التخصيص</a></li>
                <li><a href="{{ route('admin.nodes.view.servers', $node->id) }}">الخوادم</a></li>
            </ul>
        </div>
    </div>
</div>
<form action="{{ route('admin.nodes.view.settings', $node->id) }}" method="POST">
    <div class="row">
        <div class="col-sm-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">الإعدادات</h3>
                </div>
                <div class="box-body row">
                    <div class="form-group col-xs-12">
                        <label for="name" class="control-label">اسم العقدة</label>
                        <div>
                            <input type="text" autocomplete="off" name="name" class="form-control" value="{{ old('name', $node->name) }}" />
                            <p class="text-muted"><small>حدود الأحرف: <code>a-zA-Z0-9_.-</code> و <code>[مسافة]</code> (الحد الأدنى 1، الحد الأقصى 100 حرف).</small></p>
                        </div>
                    </div>
                    <div class="form-group col-xs-12">
                        <label for="description" class="control-label">الوصف</label>
                        <div>
                            <textarea name="description" id="description" rows="4" class="form-control">{{ $node->description }}</textarea>
                        </div>
                    </div>
                    <div class="form-group col-xs-12">
                        <label for="name" class="control-label">الموقع</label>
                        <div>
                            <select name="location_id" class="form-control">
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ (((int) old('location_id', $node->location_id)) === $location->id) ? 'selected' : '' }}>{{ $location->long }} ({{ $location->short }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group col-xs-12">
                        <label for="public" class="control-label">السماح بالتخصيص التلقائي <sup><a data-toggle="tooltip" data-placement="top" title="السماح بالتخصيص التلقائي لهذه العقدة؟">?</a></sup></label>
                        <div>
                            <input type="radio" name="public" value="1" {{ (old('public', $node->public)) ? 'checked' : '' }} id="public_1" checked> <label for="public_1" style="padding-left:5px;">نعم</label><br />
                            <input type="radio" name="public" value="0" {{ (old('public', $node->public)) ? '' : 'checked' }} id="public_0"> <label for="public_0" style="padding-left:5px;">لا</label>
                        </div>
                    </div>
                    <div class="form-group col-xs-12">
                        <label for="fqdn" class="control-label">اسم النطاق المؤهل بالكامل (FQDN)</label>
                        <div>
                            <input type="text" autocomplete="off" name="fqdn" class="form-control" value="{{ old('fqdn', $node->fqdn) }}" />
                        </div>
                        <p class="text-muted"><small>يرجى إدخال اسم النطاق (مثال <code>node.example.com</code>) لاستخدامه في الاتصال بالخفي (الدايمون). لا يمكن استخدام عنوان IP إلا إذا كنت لا تستخدم SSL لهذه العقدة.
                                <a tabindex="0" data-toggle="popover" data-trigger="focus" title="لماذا أحتاج إلى FQDN؟" data-content="لتأمين الاتصالات بين الخادم الخاص بك وهذه العقدة، نستخدم SSL. لا يمكننا إنشاء شهادة SSL لعناوين IP، وبالتالي ستحتاج إلى تقديم FQDN.">لماذا؟</a>
                            </small></p>
                    </div>
                    <div class="form-group col-xs-12">
                        <label class="form-label"><span class="label label-warning"><i class="fa fa-power-off"></i></span> الاتصال عبر SSL</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pSSLTrue" value="https" name="scheme" {{ (old('scheme', $node->scheme) === 'https') ? 'checked' : '' }}>
                                <label for="pSSLTrue"> استخدام اتصال SSL</label>
                            </div>
                            <div class="radio radio-danger radio-inline">
                                <input type="radio" id="pSSLFalse" value="http" name="scheme" {{ (old('scheme', $node->scheme) !== 'https') ? 'checked' : '' }}>
                                <label for="pSSLFalse"> استخدام اتصال HTTP</label>
                            </div>
                        </div>
                        <p class="text-muted small">في معظم الحالات، يجب عليك تحديد استخدام اتصال SSL. إذا كنت تستخدم عنوان IP أو لا ترغب في استخدام SSL على الإطلاق، حدد اتصال HTTP.</p>
                    </div>
                    <div class="form-group col-xs-12">
                        <label class="form-label"><span class="label label-warning"><i class="fa fa-power-off"></i></span> خلف بروكسي</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pProxyFalse" value="0" name="behind_proxy" {{ (old('behind_proxy', $node->behind_proxy) == false) ? 'checked' : '' }}>
                                <label for="pProxyFalse"> ليس خلف بروكسي </label>
                            </div>
                            <div class="radio radio-info radio-inline">
                                <input type="radio" id="pProxyTrue" value="1" name="behind_proxy" {{ (old('behind_proxy', $node->behind_proxy) == true) ? 'checked' : '' }}>
                                <label for="pProxyTrue"> خلف بروكسي </label>
                            </div>
                        </div>
                        <p class="text-muted small">إذا كنت تشغل الخفي (الدايمون) خلف بروكسي مثل Cloudflare، حدد هذا الخيار لتجنب بحث الخفي عن الشهادات عند التشغيل.</p>
                    </div>
                    <div class="form-group col-xs-12">
                        <label class="form-label"><span class="label label-warning"><i class="fa fa-wrench"></i></span> وضع الصيانة</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pMaintenanceFalse" value="0" name="maintenance_mode" {{ (old('maintenance_mode', $node->maintenance_mode) == false) ? 'checked' : '' }}>
                                <label for="pMaintenanceFalse"> معطل</label>
                            </div>
                            <div class="radio radio-warning radio-inline">
                                <input type="radio" id="pMaintenanceTrue" value="1" name="maintenance_mode" {{ (old('maintenance_mode', $node->maintenance_mode) == true) ? 'checked' : '' }}>
                                <label for="pMaintenanceTrue"> مفعل</label>
                            </div>
                        </div>
                        <p class="text-muted small">إذا تم وضع علامة على العقدة كـ "تحت الصيانة"، فلن يتمكن المستخدمون من الوصول إلى الخوادم الموجودة على هذه العقدة.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">حدود التخصيص</h3>
                </div>
                <div class="box-body row">
                    <div class="col-xs-12">
                        <div class="row">
                            <div class="form-group col-xs-6">
                                <label for="memory" class="control-label">إجمالي الذاكرة</label>
                                <div class="input-group">
                                    <input type="text" name="memory" class="form-control" data-multiplicator="true" value="{{ old('memory', $node->memory) }}"/>
                                    <span class="input-group-addon">MiB</span>
                                </div>
                            </div>
                            <div class="form-group col-xs-6">
                                <label for="memory_overallocate" class="control-label">الإفراط في التخصيص</label>
                                <div class="input-group">
                                    <input type="text" name="memory_overallocate" class="form-control" value="{{ old('memory_overallocate', $node->memory_overallocate) }}"/>
                                    <span class="input-group-addon">%</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted small">أدخل المبلغ الإجمالي للذاكرة المتاحة على هذه العقدة لتخصيصها للخوادم. يمكنك أيضاً تقديم نسبة مئوية تسمح بتخصيص أكثر من الذاكرة المحددة.</p>
                    </div>
                    <div class="col-xs-12">
                        <div class="row">
                            <div class="form-group col-xs-6">
                                <label for="disk" class="control-label">مساحة التخزين</label>
                                <div class="input-group">
                                    <input type="text" name="disk" class="form-control" data-multiplicator="true" value="{{ old('disk', $node->disk) }}"/>
                                    <span class="input-group-addon">MiB</span>
                                </div>
                            </div>
                            <div class="form-group col-xs-6">
                                <label for="disk_overallocate" class="control-label">الإفراط في التخصيص</label>
                                <div class="input-group">
                                    <input type="text" name="disk_overallocate" class="form-control" value="{{ old('disk_overallocate', $node->disk_overallocate) }}"/>
                                    <span class="input-group-addon">%</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted small">أدخل المبلغ الإجمالي لمساحة التخزين المتاحة على هذه العقدة لتخصيصها للخوادم. يمكنك أيضاً تقديم نسبة مئوية ستحدد مقدار مساحة التخزين التي تسمح بتجاوز الحد المحدد.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">التكوين العام</h3>
                </div>
                <div class="box-body row">
                    <div class="form-group col-xs-12">
                        <label for="disk_overallocate" class="control-label">الحد الأقصى لحجم ملفات الرفع عبر الويب</label>
                        <div class="input-group">
                            <input type="text" name="upload_size" class="form-control" value="{{ old('upload_size', $node->upload_size) }}"/>
                            <span class="input-group-addon">MiB</span>
                        </div>
                        <p class="text-muted"><small>أدخل الحد الأقصى لحجم الملفات التي يمكن رفعها من خلال مدير الملفات عبر الويب.</small></p>
                    </div>
                    <div class="col-xs-12">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="daemonListen" class="control-label"><span class="label label-warning"><i class="fa fa-power-off"></i></span> منفذ الخفي</label>
                                <div>
                                    <input type="text" name="daemonListen" class="form-control" value="{{ old('daemonListen', $node->daemonListen) }}"/>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="daemonSFTP" class="control-label"><span class="label label-warning"><i class="fa fa-power-off"></i></span> منفذ SFTP للخفي</label>
                                <div>
                                    <input type="text" name="daemonSFTP" class="form-control" value="{{ old('daemonSFTP', $node->daemonSFTP) }}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-muted"><small>يدير الخفي (الدايمون) حاوية SFTP خاصة به ولا يستخدم عملية SSHd على الخادم المادي الرئيسي. <strong>لا تستخدم نفس المنفذ الذي خصصته لعملية SSH للخادم المادي الخاص بك.</strong></small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">حفظ الإعدادات</h3>
                </div>
                <div class="box-body row">
                    <div class="form-group col-sm-6">
                        <div>
                            <input type="checkbox" name="reset_secret" id="reset_secret" /> <label for="reset_secret" class="control-label">إعادة تعيين المفتاح الرئيسي للخفي</label>
                        </div>
                        <p class="text-muted"><small>ستؤدي إعادة تعيين المفتاح الرئيسي للخفي (الدايمون) إلى إبطال أي طلب قادم من المفتاح القديم. يُستخدم هذا المفتاح لجميع العمليات الحساسة على الخفي بما في ذلك إنشاء الخادم وحذفه. نقترح تغيير هذا المفتاح بانتظام لأسباب أمنية.</small></p>
                    </div>
                </div>
                <div class="box-footer">
                    {!! method_field('PATCH') !!}
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-primary pull-right">حفظ التغييرات</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    <script>
    $('[data-toggle="popover"]').popover({
        placement: 'auto'
    });
    $('select[name="location_id"]').select2();
    </script>
@endsection