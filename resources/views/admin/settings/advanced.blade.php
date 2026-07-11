@extends('layouts.admin')
@include('partials/admin/settings.nav', ['activeTab' => 'advanced'])

@section('title')
    الإعدادات المتقدمة
@endsection

@section('content-header')
    <h1>الإعدادات المتقدمة<small>تكوين الإعدادات المتقدمة لـ Pterodactyl.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li class="active">الإعدادات</li>
    </ol>
@endsection

@section('content')
    @yield('settings::nav')
    <div class="row">
        <div class="col-xs-12">
            <form action="" method="POST">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">reCAPTCHA</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label">الحالة</label>
                                <div>
                                    <select class="form-control" name="recaptcha:enabled">
                                        <option value="true">مفعل</option>
                                        <option value="false" @if(old('recaptcha:enabled', config('recaptcha.enabled')) == '0') selected @endif>معطل</option>
                                    </select>
                                    <p class="text-muted small">إذا تم التفعيل، ستقوم نماذج تسجيل الدخول ونماذج إعادة تعيين كلمة المرور بإجراء فحص كابتشا صامت وعرض كابتشا مرئي عند الحاجة.</p>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label">مفتاح الموقع</label>
                                <div>
                                    <input type="text" required class="form-control" name="recaptcha:website_key" value="{{ old('recaptcha:website_key', config('recaptcha.website_key')) }}">
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label">المفتاح السري</label>
                                <div>
                                    <input type="text" required class="form-control" name="recaptcha:secret_key" value="{{ old('recaptcha:secret_key', config('recaptcha.secret_key')) }}">
                                    <p class="text-muted small">يستخدم للتواصل بين موقعك و Google. تأكد من الاحتفاظ به سرياً.</p>
                                </div>
                            </div>
                        </div>
                        @if($showRecaptchaWarning)
                            <div class="row">
                                <div class="col-xs-12">
                                    <div class="alert alert-warning no-margin">
                                        أنت تستخدم حالياً مفاتيح reCAPTCHA التي تم شحنها مع هذه اللوحة. لتحسين الأمان، يُوصى <a href="https://www.google.com/recaptcha/admin">بتوليد مفاتيح reCAPTCHA غير مرئية جديدة</a> مرتبطة تحديداً بموقعك الإلكتروني.
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">اتصالات HTTP</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label">مهلة الاتصال</label>
                                <div>
                                    <input type="number" required class="form-control" name="pterodactyl:guzzle:connect_timeout" value="{{ old('pterodactyl:guzzle:connect_timeout', config('pterodactyl.guzzle.connect_timeout')) }}">
                                    <p class="text-muted small">مقدار الوقت بالثواني لانتظار فتح الاتصال قبل ظهور خطأ.</p>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">مهلة الطلب</label>
                                <div>
                                    <input type="number" required class="form-control" name="pterodactyl:guzzle:timeout" value="{{ old('pterodactyl:guzzle:timeout', config('pterodactyl.guzzle.timeout')) }}">
                                    <p class="text-muted small">مقدار الوقت بالثواني لانتظار اكتمال الطلب قبل ظهور خطأ.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">إنشاء التخصيص التلقائي</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label">الحالة</label>
                                <div>
                                    <select class="form-control" name="pterodactyl:client_features:allocations:enabled">
                                        <option value="false">معطل</option>
                                        <option value="true" @if(old('pterodactyl:client_features:allocations:enabled', config('pterodactyl.client_features.allocations.enabled'))) selected @endif>مفعل</option>
                                    </select>
                                    <p class="text-muted small">إذا تم التفعيل، سيكون لدى المستخدمين خيار إنشاء تخصيصات جديدة تلقائياً لخادمهم عبر الواجهة الأمامية.</p>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label">منفذ البداية</label>
                                <div>
                                    <input type="number" class="form-control" name="pterodactyl:client_features:allocations:range_start" value="{{ old('pterodactyl:client_features:allocations:range_start', config('pterodactyl.client_features.allocations.range_start')) }}">
                                    <p class="text-muted small">منفذ البداية في النطاق الذي يمكن تخصيصه تلقائياً.</p>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label">منفذ النهاية</label>
                                <div>
                                    <input type="number" class="form-control" name="pterodactyl:client_features:allocations:range_end" value="{{ old('pterodactyl:client_features:allocations:range_end', config('pterodactyl.client_features.allocations.range_end')) }}">
                                    <p class="text-muted small">منفذ النهاية في النطاق الذي يمكن تخصيصه تلقائياً.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-footer">
                        {{ csrf_field() }}
                        <button type="submit" name="_method" value="PATCH" class="btn btn-sm btn-primary pull-right">حفظ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection