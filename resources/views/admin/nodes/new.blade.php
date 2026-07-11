@extends('layouts.admin')

@section('title')
    العقد &rarr; جديدة
@endsection

@section('content-header')
    <h1>عقدة جديدة<small>إنشاء عقدة محلية أو عن بعد لتثبيت الخوادم عليها.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.nodes') }}">العقد</a></li>
        <li class="active">جديدة</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.nodes.new') }}" method="POST">
    <div class="row">
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">التفاصيل الأساسية</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label for="pName" class="form-label">الاسم</label>
                        <input type="text" name="name" id="pName" class="form-control" value="{{ old('name') }}"/>
                        <p class="text-muted small">حدود الأحرف: <code>a-zA-Z0-9_.-</code> و <code>[مسافة]</code> (الحد الأدنى 1، الحد الأقصى 100 حرف).</p>
                    </div>
                    <div class="form-group">
                        <label for="pDescription" class="form-label">الوصف</label>
                        <textarea name="description" id="pDescription" rows="4" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="pLocationId" class="form-label">الموقع</label>
                        <select name="location_id" id="pLocationId">
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ $location->id != old('location_id') ?: 'selected' }}>{{ $location->short }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">رؤية العقدة</label>
                        <div>
                            <div class="radio radio-success radio-inline">

                                <input type="radio" id="pPublicTrue" value="1" name="public" checked>
                                <label for="pPublicTrue"> عامة </label>
                            </div>
                            <div class="radio radio-danger radio-inline">
                                <input type="radio" id="pPublicFalse" value="0" name="public">
                                <label for="pPublicFalse"> خاصة </label>
                            </div>
                        </div>
                        <p class="text-muted small">بتعيين العقدة إلى <code>خاصة</code> ستمنع إمكانية النشر التلقائي إلى هذه العقدة.
                    </div>
                    <div class="form-group">
                        <label for="pFQDN" class="form-label">FQDN</label>
                        <input type="text" name="fqdn" id="pFQDN" class="form-control" value="{{ old('fqdn') }}"/>
                        <p class="text-muted small">يرجى إدخال اسم النطاق (مثال <code>node.example.com</code>) لاستخدامه في الاتصال بالخفي (الدايمون). يمكن استخدام عنوان IP <em>فقط</em> إذا كنت لا تستخدم SSL لهذه العقدة.</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">الاتصال عبر SSL</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pSSLTrue" value="https" name="scheme" checked>
                                <label for="pSSLTrue"> استخدام اتصال SSL</label>
                            </div>
                            <div class="radio radio-danger radio-inline">
                                <input type="radio" id="pSSLFalse" value="http" name="scheme" @if(request()->isSecure()) disabled @endif>
                                <label for="pSSLFalse"> استخدام اتصال HTTP</label>
                            </div>
                        </div>
                        @if(request()->isSecure())
                            <p class="text-danger small">تم تكوين لوحتك حالياً لاستخدام اتصال آمن. لكي تتمكن المتصفحات من الاتصال بالعقدة الخاصة بك، <strong>يجب</strong> استخدام اتصال SSL.</p>
                        @else
                            <p class="text-muted small">في معظم الحالات، يجب عليك تحديد استخدام اتصال SSL. إذا كنت تستخدم عنوان IP أو لا ترغب في استخدام SSL على الإطلاق، حدد اتصال HTTP.</p>
                        @endif
                    </div>
                    <div class="form-group">
                        <label class="form-label">خلف بروكسي</label>
                        <div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pProxyFalse" value="0" name="behind_proxy" checked>
                                <label for="pProxyFalse"> ليس خلف بروكسي </label>
                            </div>
                            <div class="radio radio-info radio-inline">
                                <input type="radio" id="pProxyTrue" value="1" name="behind_proxy">
                                <label for="pProxyTrue"> خلف بروكسي </label>
                            </div>
                        </div>
                        <p class="text-muted small">إذا كنت تشغل الخفي (الدايمون) خلف بروكسي مثل Cloudflare، حدد هذا الخيار لتجنب بحث الخفي عن الشهادات عند التشغيل.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">التكوين</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="pDaemonBase" class="form-label">دليل ملفات الخادم للخفي</label>
                            <input type="text" name="daemonBase" id="pDaemonBase" class="form-control" value="/var/lib/pterodactyl/volumes" />
                            <p class="text-muted small">أدخل الدليل حيث يجب تخزين ملفات الخادم. <strong>إذا كنت تستخدم OVH، يجب عليك التحقق من مخطط التقسيم الخاص بك. قد تحتاج إلى استخدام <code>/home/daemon-data</code> للحصول على مساحة كافية.</strong></p>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pMemory" class="form-label">إجمالي الذاكرة</label>
                            <div class="input-group">
                                <input type="text" name="memory" data-multiplicator="true" class="form-control" id="pMemory" value="{{ old('memory') }}"/>
                                <span class="input-group-addon">MiB</span>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pMemoryOverallocate" class="form-label">الإفراط في تخصيص الذاكرة</label>
                            <div class="input-group">
                                <input type="text" name="memory_overallocate" class="form-control" id="pMemoryOverallocate" value="{{ old('memory_overallocate') }}"/>
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <p class="text-muted small">أدخل المبلغ الإجمالي للذاكرة المتاحة للخوادم الجديدة. إذا كنت ترغب في السماح بالإفراط في تخصيص الذاكرة، أدخل النسبة المئوية التي تريد السماح بها. لتعطيل التحقق من الإفراط في التخصيص، أدخل <code>-1</code> في الحقل. إدخال <code>0</code> سيمنع إنشاء خوادم جديدة إذا كان ذلك سيجعل العقدة تتجاوز الحد.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="pDisk" class="form-label">إجمالي مساحة التخزين</label>
                            <div class="input-group">
                                <input type="text" name="disk" data-multiplicator="true" class="form-control" id="pDisk" value="{{ old('disk') }}"/>
                                <span class="input-group-addon">MiB</span>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pDiskOverallocate" class="form-label">الإفراط في تخصيص مساحة التخزين</label>
                            <div class="input-group">
                                <input type="text" name="disk_overallocate" class="form-control" id="pDiskOverallocate" value="{{ old('disk_overallocate') }}"/>
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <p class="text-muted small">أدخل المبلغ الإجمالي لمساحة التخزين المتاحة للخوادم الجديدة. إذا كنت ترغب في السماح بالإفراط في تخصيص مساحة التخزين، أدخل النسبة المئوية التي تريد السماح بها. لتعطيل التحقق من الإفراط في التخصيص، أدخل <code>-1</code> في الحقل. إدخال <code>0</code> سيمنع إنشاء خوادم جديدة إذا كان ذلك سيجعل العقدة تتجاوز الحد.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="pDaemonListen" class="form-label">منفذ الخفي</label>
                            <input type="text" name="daemonListen" class="form-control" id="pDaemonListen" value="8080" />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pDaemonSFTP" class="form-label">منفذ SFTP للخفي</label>
                            <input type="text" name="daemonSFTP" class="form-control" id="pDaemonSFTP" value="2022" />
                        </div>
                        <div class="col-md-12">
                            <p class="text-muted small">يدير الخفي (الدايمون) حاوية SFTP خاصة به ولا يستخدم عملية SSHd على الخادم المادي الرئيسي. <strong>لا تستخدم نفس المنفذ الذي خصصته لعملية SSH للخادم المادي الخاص بك.</strong> إذا كنت ستشغل الخفي خلف CloudFlare&reg;، يجب عليك تعيين منفذ الخفي إلى <code>8443</code> للسماح ببروكسي WebSocket عبر SSL.</p>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-success pull-right">إنشاء عقدة</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('#pLocationId').select2();
    </script>
@endsection