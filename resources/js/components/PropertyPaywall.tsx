import PaywallSkyline from '@/components/PaywallSkyline';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useLocale, useTranslations } from '@/hooks/useLocalization';
import { cn } from '@/lib/utils';
import { useForm } from '@inertiajs/react';
import { CheckIcon, LockSimpleIcon } from '@phosphor-icons/react';
import type { FormEvent } from 'react';

interface PropertyPaywallProps {
    propertyId: number;
    onUnlock: (data: { name: string; phone: string; email: string }) => void;
}

interface FieldProps {
    id: string;
    label: string;
    type: string;
    value: string;
    error?: string;
    required?: boolean;
    autoComplete: string;
    isRtl: boolean;
    onChange: (value: string) => void;
}

function Field({ id, label, type, value, error, required = false, autoComplete, isRtl, onChange }: FieldProps) {
    return (
        <div className="flex flex-col gap-1">
            <Label htmlFor={id} className="text-sm font-medium text-text-primary">
                {label}
                {required && <span className="text-primary-deep"> *</span>}
            </Label>
            <Input
                id={id}
                type={type}
                value={value}
                onChange={(event) => onChange(event.target.value)}
                autoComplete={autoComplete}
                required={required}
                aria-invalid={!!error}
                dir={type === 'tel' || type === 'email' ? 'ltr' : isRtl ? 'rtl' : 'ltr'}
                className={cn(
                    'h-11 rounded-xl border-ui-3 bg-ui-1 px-4 text-base text-text-primary focus-visible:border-secondary focus-visible:ring-secondary/15',
                    isRtl ? 'text-right' : 'text-left',
                )}
            />
            {error && <p className="text-sm text-red-600">{error}</p>}
        </div>
    );
}

export default function PropertyPaywall({ propertyId, onUnlock }: PropertyPaywallProps) {
    const { isRtl } = useTranslations('components');
    const { isArabic } = useLocale();
    const { data, setData, post, processing, errors, reset } = useForm({
        property_id: propertyId,
        name: '',
        phone: '',
        email: '',
    });

    const copy = (english: string, arabic: string) => (isArabic ? arabic : english);

    const benefits = [copy('Full description', 'الوصف الكامل'), copy('Map location', 'الموقع على الخريطة'), copy('Brochure PDF', 'البروشور PDF')];

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();

        post('/property-inquiries', {
            preserveScroll: true,
            onSuccess: () => {
                onUnlock({ name: data.name, phone: data.phone, email: data.email });
                reset('name', 'phone', 'email');
            },
        });
    };

    return (
        <div className="grid overflow-hidden rounded-[24px] bg-ui-1 shadow-[0_16px_40px_rgba(18,56,70,0.16)] md:grid-cols-2">
            <div className="relative flex flex-col gap-3 overflow-hidden bg-[radial-gradient(120%_90%_at_85%_100%,rgba(200,169,106,0.45)_0%,rgba(200,169,106,0)_55%),linear-gradient(160deg,#0f2f3b_0%,#123846_50%,#1d789f_100%)] p-5 pb-0 text-ui-1 sm:p-6 sm:pb-0">
                <div className="flex items-center gap-3">
                    <span className="flex size-10 shrink-0 items-center justify-center rounded-xl border border-ui-1/25 bg-ui-1/15">
                        <LockSimpleIcon size={20} weight="bold" />
                    </span>
                    <h3 className="font-serif text-2xl leading-tight sm:text-[26px]">{copy('See the full details', 'اعرض التفاصيل كاملة')}</h3>
                </div>
                <p className="text-[15px] leading-relaxed text-ui-1/90">{copy('Leave your name and number to unlock:', 'سجّل اسمك ورقمك لعرض:')}</p>
                <ul className="flex flex-wrap gap-2">
                    {benefits.map((benefit) => (
                        <li
                            key={benefit}
                            className="flex items-center gap-1.5 rounded-full bg-ui-1/12 px-3 py-1.5 text-sm font-medium ring-1 ring-ui-1/20"
                        >
                            <CheckIcon size={14} weight="bold" className="text-accent-primary" />
                            {benefit}
                        </li>
                    ))}
                </ul>
                <div className="-mx-5 mt-auto h-24 sm:-mx-6 sm:h-28">
                    <PaywallSkyline className="block h-full w-full" fit="slice" />
                </div>
            </div>

            <form onSubmit={handleSubmit} className="flex flex-col justify-center gap-3 p-5 sm:p-6">
                <Field
                    id="paywall-name"
                    label={copy('Full name', 'الاسم الكامل')}
                    type="text"
                    value={data.name}
                    error={errors.name}
                    required
                    autoComplete="name"
                    isRtl={isRtl}
                    onChange={(value) => setData('name', value)}
                />
                <Field
                    id="paywall-phone"
                    label={copy('Phone number', 'رقم الجوال')}
                    type="tel"
                    value={data.phone}
                    error={errors.phone}
                    required
                    autoComplete="tel"
                    isRtl={isRtl}
                    onChange={(value) => setData('phone', value)}
                />
                <Field
                    id="paywall-email"
                    label={copy('Email (optional)', 'البريد الإلكتروني (اختياري)')}
                    type="email"
                    value={data.email}
                    error={errors.email}
                    autoComplete="email"
                    isRtl={isRtl}
                    onChange={(value) => setData('email', value)}
                />
                {errors.property_id && <p className="text-sm text-red-600">{errors.property_id}</p>}
                <button
                    type="submit"
                    disabled={processing || !data.name.trim() || !data.phone.trim()}
                    className="mt-1 flex min-h-11 items-center justify-center gap-2 rounded-full bg-secondary px-6 text-base font-semibold text-ui-1 transition-colors hover:bg-primary-deep disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {processing && <span className="size-4 animate-spin rounded-full border-2 border-ui-1 border-t-transparent" />}
                    {processing ? copy('Sending...', 'جارٍ الإرسال...') : copy('Show full details', 'اعرض التفاصيل')}
                </button>
                <p className="text-center text-xs text-text-secondary">
                    {copy(
                        'Access lasts 30 days for every property. We only use your details for this property.',
                        'يستمر الوصول 30 يوماً لكل العقارات، ونستخدم بياناتك لهذا العقار فقط.',
                    )}
                </p>
            </form>
        </div>
    );
}
