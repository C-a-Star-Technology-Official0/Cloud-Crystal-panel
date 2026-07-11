export enum SocketEvent {
    DAEMON_MESSAGE = 'رسالة الخفي',
    DAEMON_ERROR = 'خطأ الخفي',
    INSTALL_OUTPUT = 'مخرجات التثبيت',
    INSTALL_STARTED = 'بدأ التثبيت',
    INSTALL_COMPLETED = 'اكتمل التثبيت',
    CONSOLE_OUTPUT = 'مخرجات وحدة التحكم',
    STATUS = 'الحالة',
    STATS = 'الإحصائيات',
    TRANSFER_LOGS = 'سجلات النقل',
    TRANSFER_STATUS = 'حالة النقل',
    BACKUP_COMPLETED = 'اكتمل النسخ الاحتياطي',
    BACKUP_RESTORE_COMPLETED = 'اكتملت استعادة النسخ الاحتياطي',
}

export enum SocketRequest {
    SEND_LOGS = 'إرسال السجلات',
    SEND_STATS = 'إرسال الإحصائيات',
    SET_STATE = 'تعيين الحالة',
}