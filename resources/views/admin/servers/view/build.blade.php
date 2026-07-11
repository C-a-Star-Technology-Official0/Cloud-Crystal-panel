@extends('layouts.admin')

@section('title')
    الخادم — {{ $server->name }}: تفاصيل البناء
@endsection

@section('content-header')
    <h1>{{ $server->name }}<small>التحكم في التخصيصات وموارد النظام لهذا الخادم.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.servers') }}">الخوادم</a></li>
        <li><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->name }}</a></li>
        <li class="active">تكوين البناء</li>
    </ol>
@endsection

@section('content')
@include('admin.servers.partials.navigation')
<div class="row">
    <form action="{{ route('admin.servers.view.build', $server->id) }}" method="POST">
        <div class="col-sm-5">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">إدارة الموارد</h3>
                </div>
                <div class="box-body">
                <div class="form-group">
                        <label for="cpu" class="control-label">حد المعالج</label>
                        <div class="input-group">
                            <input type="text" name="cpu" class="form-control" value="{{ old('cpu', $server->cpu) }}"/>
                            <span class="input-group-addon">%</span>
                        </div>
                        <p class="text-muted small">يعتبر كل نواة <em>افتراضية</em> (خيط) على النظام <code>100%</code>. تعيين هذه القيمة إلى <code>0</code> سيسمح للخادم باستخدام وقت المعالج دون قيود.</p>
                    </div>
                    <div class="form-group">
                        <label for="threads" class="control-label">تثبيت المعالج</label>
                        <div>
                            <input type="text" name="threads" class="form-control" value="{{ old('threads', $server->threads) }}"/>
                        </div>
                        <p class="text-muted small"><strong>متقدم:</strong> أدخل نوى المعالج المحددة التي يمكن لهذه العملية العمل عليها، أو اتركه فارغاً للسماح بجميع النوى. يمكن أن يكون رقماً واحداً، أو قائمة مفصولة بفواصل. مثال: <code>0</code>، <code>0-1,3</code>، أو <code>0,1,3,4</code>.</p>
                    </div>
                    <div class="form-group">
                        <label for="memory" class="control-label">الذاكرة المخصصة</label>
                        <div class="input-group">
                            <input type="text" name="memory" data-multiplicator="true" class="form-control" value="{{ old('memory', $server->memory) }}"/>
                            <span class="input-group-addon">MiB</span>
                        </div>
                        <p class="text-muted small">الحد الأقصى للذاكرة المسموح بها لهذه الحاوية. تعيين هذا إلى <code>0</code> سيسمح بذاكرة غير محدودة في الحاوية.</p>
                    </div>
                    <div class="form-group">
                        <label for="swap" class="control-label">مساحة التبديل المخصصة</label>
                        <div class="input-group">
                            <input type="text" name="swap" data-multiplicator="true" class="form-control" value="{{ old('swap', $server->swap) }}"/>
                            <span class="input-group-addon">MiB</span>
                        </div>
                        <p class="text-muted small">تعيين هذا إلى <code>0</code> سيعطل مساحة التبديل على هذا الخادم. تعيين إلى <code>-1</code> سيسمح بمساحة تبديل غير محدودة.</p>
                    </div>
                    <div class="form-group">
                        <label for="cpu" class="control-label">حد مساحة التخزين</label>
                        <div class="input-group">
                            <input type="text" name="disk" class="form-control" value="{{ old('disk', $server->disk) }}"/>
                            <span class="input-group-addon">MiB</span>
                        </div>
                        <p class="text-muted small">لن يُسمح لهذا الخادم بالتشغيل إذا كان يستخدم أكثر من هذه المساحة. إذا تجاوز الخادم هذا الحد أثناء التشغيل، سيتم إيقافه بشكل آمن وقفله حتى تتوفر مساحة كافية. عيّن إلى <code>0</code> للسماح باستخدام غير محدود للقرص.</p>
                    </div>
                    <div class="form-group">
                        <label for="io" class="control-label">نسبة I/O الكتلي</label>
                        <div>
                            <input type="text" name="io" class="form-control" value="{{ old('io', $server->io) }}"/>
                        </div>
                        <p class="text-muted small"><strong>متقدم</strong>: أداء I/O لهذا الخادم مقارنة بالحاويات <em>قيد التشغيل</em> الأخرى على النظام. يجب أن تكون القيمة بين <code>10</code> و <code>1000</code>.</p>
                    </div>
                    <div class="form-group">
                        <label for="cpu" class="control-label">قاتل OOM</label>
                        <div>
                            <div class="radio radio-danger radio-inline">
                                <input type="radio" id="pOomKillerEnabled" value="0" name="oom_disabled" @if(!$server->oom_disabled)checked @endif>
                                <label for="pOomKillerEnabled">مفعل</label>
                            </div>
                            <div class="radio radio-success radio-inline">
                                <input type="radio" id="pOomKillerDisabled" value="1" name="oom_disabled" @if($server->oom_disabled)checked @endif>
                                <label for="pOomKillerDisabled">معطل</label>
                            </div>
                            <p class="text-muted small">
                                قد يؤدي تمكين قاتل OOM إلى خروج عمليات الخادم بشكل غير متوقع.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-7">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title">حدود ميزات التطبيق</h3>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="form-group col-xs-6">
                                    <label for="database_limit" class="control-label">حد قواعد البيانات</label>
                                    <div>
                                        <input type="text" name="database_limit" class="form-control" value="{{ old('database_limit', $server->database_limit) }}"/>
                                    </div>
                                    <p class="text-muted small">العدد الإجمالي لقواعد البيانات التي يُسمح للمستخدم بإنشائها لهذا الخادم.</p>
                                </div>
                                <div class="form-group col-xs-6">
                                    <label for="allocation_limit" class="control-label">حد التخصيصات</label>
                                    <div>
                                        <input type="text" name="allocation_limit" class="form-control" value="{{ old('allocation_limit', $server->allocation_limit) }}"/>
                                    </div>
                                    <p class="text-muted small">العدد الإجمالي للتخصيصات التي يُسمح للمستخدم بإنشائها لهذا الخادم.</p>
                                </div>
                                <div class="form-group col-xs-6">
                                    <label for="backup_limit" class="control-label">حد النسخ الاحتياطية</label>
                                    <div>
                                        <input type="text" name="backup_limit" class="form-control" value="{{ old('backup_limit', $server->backup_limit) }}"/>
                                    </div>
                                    <p class="text-muted small">العدد الإجمالي للنسخ الاحتياطية التي يمكن إنشاؤها لهذا الخادم.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title">إدارة التخصيصات</h3>
                        </div>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="pAllocation" class="control-label">منفذ اللعبة</label>
                                <select id="pAllocation" name="allocation_id" class="form-control">
                                    @foreach ($assigned as $assignment)
                                        <option value="{{ $assignment->id }}"
                                            @if($assignment->id === $server->allocation_id)
                                                selected="selected"
                                            @endif
                                        >{{ $assignment->alias }}:{{ $assignment->port }}</option>
                                    @endforeach
                                </select>
                                <p class="text-muted small">عنوان الاتصال الافتراضي الذي سيتم استخدامه لخادم اللعبة هذا.</p>
                            </div>
                            <div class="form-group">
                                <label for="pAddAllocations" class="control-label">تعيين منافذ إضافية</label>
                                <div>
                                    <select name="add_allocations[]" class="form-control" multiple id="pAddAllocations">
                                        @foreach ($unassigned as $assignment)
                                            <option value="{{ $assignment->id }}">{{ $assignment->alias }}:{{ $assignment->port }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <p class="text-muted small">يرجى ملاحظة أنه بسبب قيود البرمجيات، لا يمكنك تعيين منافذ متطابقة على عناوين IP مختلفة لنفس الخادم.</p>
                            </div>
                            <div class="form-group">
                                <label for="pRemoveAllocations" class="control-label">إزالة المنافذ الإضافية</label>
                                <div>
                                    <select name="remove_allocations[]" class="form-control" multiple id="pRemoveAllocations">
                                        @foreach ($assigned as $assignment)
                                            <option value="{{ $assignment->id }}">{{ $assignment->alias }}:{{ $assignment->port }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <p class="text-muted small">ما عليك سوى تحديد المنافذ التي ترغب في إزالتها من القائمة أعلاه. إذا كنت ترغب في تعيين منفذ على IP مختلف مستخدم بالفعل، يمكنك تحديده من اليسار وحذفه هنا.</p>
                            </div>
                        </div>
                        <div class="box-footer">
                            {!! csrf_field() !!}
                            <button type="submit" class="btn btn-primary pull-right">تحديث تكوين البناء</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
    $('#pAddAllocations').select2();
    $('#pRemoveAllocations').select2();
    $('#pAllocation').select2();
    </script>
@endsection