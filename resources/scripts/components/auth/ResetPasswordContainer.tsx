import React, { useState } from 'react';
import { RouteComponentProps } from 'react-router';
import { Link } from 'react-router-dom';
import performPasswordReset from '@/api/auth/performPasswordReset';
import { httpErrorToHuman } from '@/api/http';
import LoginFormContainer from '@/components/auth/LoginFormContainer';
import { Actions, useStoreActions } from 'easy-peasy';
import { ApplicationStore } from '@/state';
import { Formik, FormikHelpers } from 'formik';
import { object, ref, string } from 'yup';
import Field from '@/components/elements/Field';
import Input from '@/components/elements/Input';
import tw from 'twin.macro';
import Button from '@/components/elements/Button';

interface Values {
    password: string;
    passwordConfirmation: string;
}

export default ({ match, location }: RouteComponentProps<{ token: string }>) => {
    const [email, setEmail] = useState('');

    const { clearFlashes, addFlash } = useStoreActions((actions: Actions<ApplicationStore>) => actions.flashes);

    const parsed = new URLSearchParams(location.search);
    if (email.length === 0 && parsed.get('email')) {
        setEmail(parsed.get('email') || '');
    }

    const submit = ({ password, passwordConfirmation }: Values, { setSubmitting }: FormikHelpers<Values>) => {
        clearFlashes();
        performPasswordReset(email, { token: match.params.token, password, passwordConfirmation })
            .then(() => {
                // @ts-expect-error this is valid
                window.location = '/';
            })
            .catch((error) => {
                console.error(error);

                setSubmitting(false);
                addFlash({ type: 'error', title: 'خطأ', message: httpErrorToHuman(error) });
            });
    };

    return (
        <Formik
            onSubmit={submit}
            initialValues={{
                password: '',
                passwordConfirmation: '',
            }}
            validationSchema={object().shape({
                password: string()
                    .required('مطلوب كلمة مرور جديدة.')
                    .min(8, 'يجب أن تتكون كلمة المرور الجديدة من 8 أحرف على الأقل.'),
                passwordConfirmation: string()
                    .required('كلمة المرور الجديدة غير متطابقة.')
                    // @ts-expect-error this is valid
                    .oneOf([ref('password'), null], 'كلمة المرور الجديدة غير متطابقة.'),
            })}
        >
            {({ isSubmitting }) => (
                <LoginFormContainer title={'إعادة تعيين كلمة المرور'} css={tw`w-full flex`}>
                    <div>
                        <label>البريد الإلكتروني</label>
                        <Input value={email} isLight disabled />
                    </div>
                    <div css={tw`mt-6`}>
                        <Field
                            light
                            label={'كلمة المرور الجديدة'}
                            name={'password'}
                            type={'password'}
                            description={'يجب أن تتكون كلمات المرور من 8 أحرف على الأقل.'}
                        />
                    </div>
                    <div css={tw`mt-6`}>
                        <Field light label={'تأكيد كلمة المرور الجديدة'} name={'passwordConfirmation'} type={'password'} />
                    </div>
                    <div css={tw`mt-6`}>
                        <Button size={'xlarge'} type={'submit'} disabled={isSubmitting} isLoading={isSubmitting}>
                            إعادة تعيين كلمة المرور
                        </Button>
                    </div>
                    <div css={tw`mt-6 text-center`}>
                        <Link
                            to={'/auth/login'}
                            css={tw`text-xs text-neutral-500 tracking-wide no-underline uppercase hover:text-neutral-600`}
                        >
                            العودة إلى تسجيل الدخول
                        </Link>
                    </div>
                </LoginFormContainer>
            )}
        </Formik>
    );
};