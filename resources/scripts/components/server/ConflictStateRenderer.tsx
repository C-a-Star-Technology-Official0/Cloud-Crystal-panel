import React from 'react';
import { ServerContext } from '@/state/server';
import ScreenBlock from '@/components/elements/ScreenBlock';
import ServerInstallSvg from '@/assets/images/server_installing.svg';
import ServerErrorSvg from '@/assets/images/server_error.svg';
import ServerRestoreSvg from '@/assets/images/server_restore.svg';

export default () => {
    const status = ServerContext.useStoreState((state) => state.server.data?.status || null);
    const isTransferring = ServerContext.useStoreState((state) => state.server.data?.isTransferring || false);
    const isNodeUnderMaintenance = ServerContext.useStoreState(
        (state) => state.server.data?.isNodeUnderMaintenance || false
    );

    return status === 'installing' || status === 'install_failed' || status === 'reinstall_failed' ? (
        <ScreenBlock
            title={'جاري تشغيل المثبت'}
            image={ServerInstallSvg}
            message={'سيصبح خادمك جاهزاً قريباً، يرجى المحاولة مرة أخرى بعد بضع دقائق.'}
        />
    ) : status === 'suspended' ? (
        <ScreenBlock
            title={'الخادم موقف'}
            image={ServerErrorSvg}
            message={'هذا الخادم موقف ولا يمكن الوصول إليه.'}
        />
    ) : isNodeUnderMaintenance ? (
        <ScreenBlock
            title={'العقدة تحت الصيانة'}
            image={ServerErrorSvg}
            message={'عقدة هذا الخادم تخضع حالياً للصيانة.'}
        />
    ) : (
        <ScreenBlock
            title={isTransferring ? 'جاري النقل' : 'استعادة من النسخة الاحتياطية'}
            image={ServerRestoreSvg}
            message={
                isTransferring
                    ? 'يتم نقل خادمك إلى عقدة جديدة، يرجى العودة لاحقاً.'
                    : 'يتم حالياً استعادة خادمك من نسخة احتياطية، يرجى التحقق مرة أخرى بعد بضع دقائق.'
            }
        />
    );
};