import { Text } from '@/components/Typography';
import { useLocale } from '@/hooks/useLocalization';
import { Link } from '@inertiajs/react';
import { BuildingsIcon, MagnifyingGlassIcon, WhatsappLogoIcon } from '@phosphor-icons/react';

interface PropertiesEmptyStateProps {
    isFiltered?: boolean;
}

const SALES_WHATSAPP_URL = 'https://wa.me/966503422777';

export default function PropertiesEmptyState({ isFiltered = false }: PropertiesEmptyStateProps) {
    const { isArabic, getLocalizedPath } = useLocale();
    const Icon = isFiltered ? MagnifyingGlassIcon : BuildingsIcon;

    const title = isFiltered
        ? isArabic
            ? 'لا توجد عقارات تطابق بحثك'
            : 'No properties match your search'
        : isArabic
          ? 'عقارات جديدة قريباً'
          : 'New properties coming soon';

    const body = isFiltered
        ? isArabic
            ? 'جرّب كلمات أخرى أو امسح الفلاتر لعرض كل العقارات.'
            : 'Try different words or clear the filters to see every property.'
        : isArabic
          ? 'نعمل على إضافة مشاريع مختارة بعناية. أخبرنا بما تبحث عنه وسنتواصل معك أولاً.'
          : 'We are adding carefully selected projects. Tell us what you are looking for and we will reach out first.';

    return (
        <div className="flex w-full flex-col items-center gap-5 rounded-[24px] border border-dashed border-ui-3 bg-ui-2 px-6 py-14 text-center sm:py-20">
            <div className="relative flex size-24 items-center justify-center">
                <span className="absolute inset-0 animate-pulse rounded-full bg-primary-soft" />
                <span className="absolute inset-3 rounded-full bg-ui-1 ring-1 ring-accent-primary/40" />
                <Icon size={40} weight="duotone" className="relative text-secondary" />
            </div>
            <div className="flex max-w-md flex-col gap-2">
                <Text variant="heading3" className="text-text-primary">
                    {title}
                </Text>
                <p className="text-base leading-relaxed text-text-secondary">{body}</p>
            </div>
            <div className="flex flex-wrap justify-center gap-3">
                {isFiltered ? (
                    <Link
                        href={getLocalizedPath('/properties')}
                        className="inline-flex min-h-11 items-center rounded-full bg-secondary px-6 text-base font-semibold text-ui-1 transition-colors hover:bg-primary-deep"
                    >
                        {isArabic ? 'مسح الفلاتر' : 'Clear filters'}
                    </Link>
                ) : (
                    <>
                        <a
                            href={SALES_WHATSAPP_URL}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="inline-flex min-h-11 items-center gap-2 rounded-full bg-secondary px-6 text-base font-semibold text-ui-1 transition-colors hover:bg-primary-deep"
                        >
                            <WhatsappLogoIcon size={20} />
                            {isArabic ? 'تواصل عبر واتساب' : 'Message us on WhatsApp'}
                        </a>
                        <Link
                            href={getLocalizedPath('/contact')}
                            className="inline-flex min-h-11 items-center rounded-full border border-secondary px-6 text-base font-semibold text-secondary transition-colors hover:bg-secondary hover:text-ui-1"
                        >
                            {isArabic ? 'تواصل معنا' : 'Contact us'}
                        </Link>
                    </>
                )}
            </div>
        </div>
    );
}
