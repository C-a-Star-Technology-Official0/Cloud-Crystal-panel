@extends('layouts.admin')

@section('title')
    الأعشاش &rarr; البيضة: {{ $egg->name }}
@endsection

@section('content-header')
    <h1>{{ $egg->name }}<small>{{ str_limit($egg->description, 50) }}</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.nests') }}">الأعشاش</a></li>
        <li><a href="{{ route('admin.nests.view', $egg->nest->id) }}">{{ $egg->nest->name }}</a></li>
        <li class="active">{{ $egg->name }}</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="nav-tabs-custom nav-tabs-floating">
            <ul class="nav nav-tabs">
                <li class="active"><a href="{{ route('admin.nests.egg.view', $egg->id) }}">التكوين</a></li>
                <li><a href="{{ route('admin.nests.egg.variables', $egg->id) }}">المتغيرات</a></li>
                <li><a href="{{ route('admin.nests.egg.scripts', $egg->id) }}">سكريبت التثبيت</a></li>
            </ul>
        </div>
    </div>
</div>
<form action="{{ route('admin.nests.egg.view', $egg->id) }}" enctype="multipart/form-data" method="POST">
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-danger">
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-8">
                            <div class="form-group no-margin-bottom">
                                <label for="pName" class="control-label">ملف البيضة</label>
                                <div>
                                    <input type="file" name="import_file" class="form-control" style="border: 0;margin-left:-10px;" />
                                    <p class="text-muted small no-margin-bottom">إذا كنت ترغب في استبدال إعدادات هذه البيضة بتحميل ملف JSON جديد، ما عليك سوى تحديده هنا والضغط على "تحديث البيضة". لن يؤدي هذا إلى تغيير أي سلاسل بدء التشغيل أو صور Docker الحالية للخوادم الموجودة.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4">
                            {!! csrf_field() !!}
                            <button type="submit" name="_method" value="PUT" class="btn btn-sm btn-danger pull-right">تحديث البيضة</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<form action="{{ route('admin.nests.egg.view', $egg->id) }}" method="POST">
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">التكوين</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pName" class="control-label">الاسم <span class="field-required"></span></label>
                                <input type="text" id="pName" name="name" value="{{ $egg->name }}" class="form-control" />
                                <p class="text-muted small">اسم بسيط وسهل القراءة لاستخدامه كمعرف لهذه البيضة.</p>
                            </div>
                            <div class="form-group">
                                <label for="pUuid" class="control-label">UUID</label>
                                <input type="text" id="pUuid" readonly value="{{ $egg->uuid }}" class="form-control" />
                                <p class="text-muted small">هذا هو المعرف الفريد العام لهذه البيضة والذي يستخدمه الخفي (الدايمون) كمعرف.</p>
                            </div>
                            <div class="form-group">
                                <label for="pAuthor" class="control-label">المؤلف</label>
                                <input type="text" id="pAuthor" readonly value="{{ $egg->author }}" class="form-control" />
                                <p class="text-muted small">مؤلف هذا الإصدار من البيضة. سيؤدي تحميل تكوين بيضة جديد من مؤلف مختلف إلى تغيير هذا.</p>
                            </div>
                            <div class="form-group">
                                <label for="pDockerImage" class="control-label">صور Docker <span class="field-required"></span></label>
                                <textarea id="pDockerImages" name="docker_images" class="form-control" rows="4">{{ implode(PHP_EOL, $images) }}</textarea>
                                <p class="text-muted small">
                                    صور Docker المتاحة للخوادم التي تستخدم هذه البيضة. أدخل صورة واحدة في كل سطر. سيتمكن المستخدمون
                                    من الاختيار من هذه القائمة إذا تم توفير أكثر من قيمة واحدة.
                                    اختيارياً، يمكن توفير اسم عرض عن طريق إضافة الاسم قبل الصورة متبوعاً بحرف الأنبوب (|)، ثم رابط الصورة. مثال: <code>اسم العرض|ghcr.io/my/egg</code>
                                </p>
                            </div>
                            <div class="form-group">
                                <div class="checkbox checkbox-primary no-margin-bottom">
                                    <input id="pForceOutgoingIp" name="force_outgoing_ip" type="checkbox" value="1" @if($egg->force_outgoing_ip) checked @endif />
                                    <label for="pForceOutgoingIp" class="strong">فرض عنوان IP الصادر</label>
                                    <p class="text-muted small">
                                        يفرض على جميع حركة مرور الشبكة الصادرة أن يكون عنوان IP المصدر الخاص بها مُحوّلاً (NATed) إلى عنوان IP الخاص بتخصيص IP الأساسي للخادم.
                                        مطلوب لبعض الألعاب لتعمل بشكل صحيح عندما تحتوي العقدة على عناوين IP عامة متعددة.
                                        <br>
                                        <strong>
                                            تمكين هذا الخيار سيعطل الشبكات الداخلية لأي خوادم تستخدم هذه البيضة،
                                            مما يجعلها غير قادرة على الوصول داخلياً إلى خوادم أخرى على نفس العقدة.
                                        </strong>
                                    </p>
                                </div>
                            </div>

                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pDescription" class="control-label">الوصف</label>
                                <textarea id="pDescription" name="description" class="form-control" rows="8">{{ $egg->description }}</textarea>
                                <p class="text-muted small">وصف لهذه البيضة سيتم عرضه في جميع أنحاء اللوحة حسب الحاجة.</p>
                            </div>
                            <div class="form-group">
                                <label for="pStartup" class="control-label">أمر بدء التشغيل <span class="field-required"></span></label>
                                <textarea id="pStartup" name="startup" class="form-control" rows="8">{{ $egg->startup }}</textarea>
                                <p class="text-muted small">أمر بدء التشغيل الافتراضي الذي يجب استخدامه للخوادم الجديدة التي تستخدم هذه البيضة.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigFeatures" class="control-label">الميزات</label>
                                <div>
                                    <select class="form-control" name="features[]" id="pConfigFeatures" multiple>
                                        @foreach(($egg->features ?? []) as $feature)
                                            <option value="{{ $feature }}" selected>{{ $feature }}</option>
                                        @endforeach
                                    </select>
                                    <p class="text-muted small">ميزات إضافية تابعة للبيضة. مفيدة لتكوين تعديلات إضافية في اللوحة.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">إدارة العمليات</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="alert alert-warning">
                                <p>لا ينبغي تعديل خيارات التكوين التالية ما لم تكن تفهم كيفية عمل هذا النظام. إذا تم تعديلها بشكل خاطئ، فمن الممكن أن يتعطل الخفي (الدايمون).</p>
                                <p>جميع الحقول مطلوبة ما لم تختار خياراً منفصلاً من القائمة المنسدلة "نسخ الإعدادات من"، وفي هذه الحالة يمكن ترك الحقول فارغة لاستخدام القيم من تلك البيضة.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pConfigFrom" class="form-label">نسخ الإعدادات من</label>
                                <select name="config_from" id="pConfigFrom" class="form-control">
                                    <option value="">لا شيء</option>
                                    @foreach($egg->nest->eggs as $o)
                                        <option value="{{ $o->id }}" {{ ($egg->config_from !== $o->id) ?: 'selected' }}>{{ $o->name }} &lt;{{ $o->author }}&gt;</option>
                                    @endforeach
                                </select>
                                <p class="text-muted small">إذا كنت ترغب في تعيين الإعدادات الافتراضية من بيضة أخرى، حددها من القائمة أعلاه.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigStop" class="form-label">أمر الإيقاف</label>
                                <input type="text" id="pConfigStop" name="config_stop" class="form-control" value="{{ $egg->config_stop }}" />
                                <p class="text-muted small">الأمر الذي يجب إرساله إلى عمليات الخادم لإيقافها بشكل آمن. إذا كنت بحاجة إلى إرسال <code>SIGINT</code>، يجب عليك إدخال <code>^C</code> هنا.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigLogs" class="form-label">تكوين السجلات</label>
                                <textarea data-action="handle-tabs" id="pConfigLogs" name="config_logs" class="form-control" rows="6">{{ ! is_null($egg->config_logs) ? json_encode(json_decode($egg->config_logs), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '' }}</textarea>
                                <p class="text-muted small">يجب أن يكون هذا تمثيلاً JSON لمكان تخزين ملفات السجلات، وما إذا كان يجب على الخفي إنشاء سجلات مخصصة أم لا.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="pConfigFiles" class="form-label">ملفات التكوين</label>
                                <textarea data-action="handle-tabs" id="pConfigFiles" name="config_files" class="form-control" rows="6">{{ ! is_null($egg->config_files) ? json_encode(json_decode($egg->config_files), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '' }}</textarea>
                                <p class="text-muted small">يجب أن يكون هذا تمثيلاً JSON لملفات التكوين المراد تعديلها والأجزاء التي يجب تغييرها.</p>
                            </div>
                            <div class="form-group">
                                <label for="pConfigStartup" class="form-label">تكوين بدء التشغيل</label>
                                <textarea data-action="handle-tabs" id="pConfigStartup" name="config_startup" class="form-control" rows="6">{{ ! is_null($egg->config_startup) ? json_encode(json_decode($egg->config_startup), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '' }}</textarea>
                                <p class="text-muted small">يجب أن يكون هذا تمثيلاً JSON للقيم التي يجب أن يبحث عنها الخفي عند تشغيل خادم لتحديد اكتماله.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" name="_method" value="PATCH" class="btn btn-primary btn-sm pull-right">حفظ</button>
                    <a href="{{ route('admin.nests.egg.export', $egg->id) }}" class="btn btn-sm btn-info pull-right" style="margin-right:10px;">تصدير</a>
                    <button id="deleteButton" type="submit" name="_method" value="DELETE" class="btn btn-danger btn-sm muted muted-hover">
                        <i class="fa fa-trash-o"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    <script>
    $('#pConfigFrom').select2();
    $('#deleteButton').on('mouseenter', function (event) {
        $(this).find('i').html(' حذف البيضة');
    }).on('mouseleave', function (event) {
        $(this).find('i').html('');
    });
    $('textarea[data-action="handle-tabs"]').on('keydown', function(event) {
        if (event.keyCode === 9) {
            event.preventDefault();

            var curPos = $(this)[0].selectionStart;
            var prepend = $(this).val().substr(0, curPos);
            var append = $(this).val().substr(curPos);

            $(this).val(prepend + '    ' + append);
        }
    });
    $('#pConfigFeatures').select2({
        tags: true,
        selectOnClose: false,
        tokenSeparators: [',', ' '],
    });
    </script>
@endsection