@section('settings::notice')
    @if(config('pterodactyl.load_environment_only', false))
        <div class="row">
            <div class="col-xs-12">
                <div class="alert alert-danger">
                    تم تكوين لوحتك حالياً لقراءة الإعدادات من البيئة فقط. ستحتاج إلى تعيين <code>APP_ENVIRONMENT_ONLY=false</code> في ملف البيئة الخاص بك لتتمكن من تحميل الإعدادات بشكل ديناميكي.
                </div>
            </div>
        </div>
    @endif
@endsection