import { NavLink } from '@/components/Navigation/NavLink';
import PropertyPaywall from '@/components/PropertyPaywall';
import PropertyPhotoMosaic from '@/components/PropertyPhotoMosaic';
import SarAmount from '@/components/SarAmount';
import { Text } from '@/components/Typography';
import { useLocale, useTranslations } from '@/hooks/useLocalization';
import { usePropertiesUnlock } from '@/hooks/usePropertiesUnlock';
import AppLayout from '@/layouts/app-layout';
import { propertyWhatsAppUrl } from '@/lib/contact';
import { Head, Link, usePage } from '@inertiajs/react';
import {
    BuildingsIcon,
    CertificateIcon,
    DownloadSimpleIcon,
    LockSimpleIcon,
    MapPinIcon,
    RulerIcon,
    ShareNetworkIcon,
    TagIcon,
    WhatsappLogoIcon,
    type Icon as PhosphorIcon,
} from '@phosphor-icons/react';
import { useLayoutEffect, useRef, useState, type ReactNode } from 'react';

interface Property {
    id: number;
    title: string;
    title_ar?: string;
    slug: string;
    property_type: string;
    property_category: string;
    property_description: string;
    description?: string;
    description_ar?: string;
    property_area: number;
    property_location: string;
    property_location_ar?: string;
    images: string[];
    price: number;
    price_is_starting?: boolean;
    requires_unlock?: boolean;
    video?: string;
    advertising_license_number: string;
    pdf?: string;
    created_at: string;
    updated_at: string;
}

interface PropertyPageProps {
    property: Property;
    shareUrl: string;
    flash?: {
        success?: string;
        error?: string;
    };
}

const DESCRIPTION_CLASSES =
    'max-w-none text-base leading-relaxed text-text-secondary sm:text-[17px] [&_h2]:mt-8 [&_h2]:mb-3 [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:text-text-primary [&_h3]:mt-8 [&_h3]:mb-3 [&_h3]:font-serif [&_h3]:text-2xl [&_h3]:text-text-primary [&_li]:border-b [&_li]:border-ui-3 [&_li]:py-3 [&_li]:text-text-primary [&_p]:mb-4 [&_ul]:mb-4 [&_ul]:list-none [&_ul]:overflow-hidden [&_ul]:rounded-2xl [&_ul]:border [&_ul]:border-ui-3 [&_ul]:px-5 [&_ul>li:last-child]:border-b-0';

function isUrl(value: string | undefined): boolean {
    return !!value && /^https?:\/\//.test(value);
}

const LOCKED_PREVIEW_RATIO = 0.4;

function PropertyDescription({ html, isLocked }: { html: string; isLocked: boolean }) {
    const contentRef = useRef<HTMLDivElement>(null);
    const [previewHeight, setPreviewHeight] = useState<number | null>(null);

    useLayoutEffect(() => {
        const element = contentRef.current;
        if (!isLocked || !element) {
            setPreviewHeight(null);
            return;
        }

        const measure = () => setPreviewHeight(Math.round(element.scrollHeight * LOCKED_PREVIEW_RATIO));
        measure();
        const observer = new ResizeObserver(measure);
        observer.observe(element);

        return () => observer.disconnect();
    }, [html, isLocked]);

    return (
        <div className="relative">
            <div
                ref={contentRef}
                className={`${DESCRIPTION_CLASSES} ${isLocked ? 'overflow-hidden' : ''}`}
                style={isLocked ? { maxHeight: previewHeight ?? 160 } : undefined}
                dangerouslySetInnerHTML={{ __html: html }}
            />
            {isLocked && <div className="pointer-events-none absolute inset-x-0 bottom-0 h-40 bg-gradient-to-b from-ui-1/0 via-ui-1/80 to-ui-1" />}
        </div>
    );
}

function SectionHeading({ children }: { children: ReactNode }) {
    return (
        <Text variant="heading3" className="text-text-primary" as="h2">
            {children}
        </Text>
    );
}

function StatCard({ label, value, icon: Icon }: { label: string; value: ReactNode; icon: PhosphorIcon }) {
    return (
        <div className="flex min-w-0 flex-col gap-2.5 rounded-2xl bg-ui-2 p-4">
            <div className="flex items-center gap-2">
                <span className="flex size-8 shrink-0 items-center justify-center rounded-full bg-ui-1 text-primary-deep">
                    <Icon size={17} weight="duotone" />
                </span>
                <span className="truncate text-[13px] text-text-secondary">{label}</span>
            </div>
            <span className="truncate font-serif text-lg leading-tight whitespace-nowrap text-text-primary sm:text-xl">{value}</span>
        </div>
    );
}

function InfoRow({ label, value }: { label: string; value: ReactNode }) {
    return (
        <div className="flex items-center justify-between gap-4 text-[15px]">
            <span className="text-text-secondary">{label}</span>
            <span className="text-end text-text-primary">{value}</span>
        </div>
    );
}

export default function PropertyPage({ property, shareUrl }: PropertyPageProps) {
    const { props } = usePage();
    const flash = props.flash as { success?: string; error?: string } | undefined;
    const { isUnlocked: hasUnlocked, saveUnlockStatus } = usePropertiesUnlock();
    const isUnlocked = property.requires_unlock === false || hasUnlocked;
    const { currentLocale, isArabic } = useLocale();
    const { t } = useTranslations('pages');
    const [copied, setCopied] = useState(false);

    const title = isArabic && property.title_ar ? property.title_ar : property.title;
    const description = isArabic && property.description_ar ? property.description_ar : property.description;
    const locationLabel = isArabic ? property.property_location_ar : isUrl(property.property_location) ? undefined : property.property_location;
    const pdfUrl = property.pdf ? `/storage/${property.pdf}` : null;
    const whatsappUrl = propertyWhatsAppUrl({ title, url: shareUrl, isArabic, isProject: property.price_is_starting === true });

    const handleUnlock = (data: { name: string; phone: string; email: string }) => {
        saveUnlockStatus(data, property.id);
    };

    const translateOr = (key: string, fallback: string) => t(key) || fallback;

    const formatPropertyType = (type: string) => {
        const labels: Record<string, string> = { sell: 'For Sale', rent: 'For Rent', investment: 'Investment', share: 'Shared Ownership' };
        return translateOr(`property_type_${type}`, labels[type] || type);
    };

    const formatPropertyDescription = (value: string) =>
        translateOr(
            `property_description_${value}`,
            value
                .replace('_', ' ')
                .split(' ')
                .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
                .join(' '),
        );

    const formatCategory = (value: string) => translateOr(`property_category_${value}`, value.charAt(0).toUpperCase() + value.slice(1));

    const getGoogleMapsEmbedUrl = (locationUrl: string) => {
        const coordMatch = locationUrl.match(/q=([^&]+)/);
        return coordMatch ? `https://maps.google.com/maps?q=${coordMatch[1]}&z=15&output=embed` : locationUrl;
    };

    const formatDate = (dateString: string) =>
        new Date(dateString).toLocaleDateString(isArabic ? 'ar-SA' : 'en-US', {
            numberingSystem: 'latn',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });

    const handleShare = async () => {
        const url = window.location.href;
        try {
            if (navigator.share) {
                await navigator.share({ title, url });
                return;
            }
            await navigator.clipboard.writeText(url);
            setCopied(true);
            window.setTimeout(() => setCopied(false), 2000);
        } catch {
            // The visitor closed the share sheet; nothing to do.
        }
    };

    const pillClass =
        'inline-flex min-h-11 items-center gap-2 rounded-full border border-ui-3 px-4 text-[15px] font-medium text-secondary transition-colors hover:border-secondary';

    const lockedNote = (
        <a href="#unlock" className="inline-flex items-center gap-2 text-sm font-medium text-primary-deep hover:text-secondary">
            <LockSimpleIcon size={16} />
            {isArabic ? 'سجّل بياناتك لقراءة المزيد وعرض الموقع والبروشور' : 'Share your details to read more and see the location and brochure'}
        </a>
    );

    return (
        <AppLayout color="white" section="hero" whatsappUrl={whatsappUrl}>
            <Head title={title} />

            {flash?.success && <div className="fixed top-4 right-4 z-50 rounded-lg bg-green-500 px-6 py-3 text-white shadow-lg">{flash.success}</div>}
            {flash?.error && <div className="fixed top-4 right-4 z-50 rounded-lg bg-red-500 px-6 py-3 text-white shadow-lg">{flash.error}</div>}

            <section id="hero" className="-mt-20 flex w-full max-w-6xl flex-col gap-8 px-4 pt-24 pb-24 sm:px-6 sm:pt-32 md:gap-10 md:px-10 md:pt-44">
                <div className="flex flex-col gap-4">
                    <NavLink href="/properties" className="text-text-secondary" arrow={true}>
                        {translateOr('go_back', 'Go Back')}
                    </NavLink>

                    <div className="flex flex-wrap items-end justify-between gap-6">
                        <div className="flex flex-col gap-3">
                            <div className="flex flex-wrap gap-2">
                                <span className="rounded-full bg-primary-soft px-3 py-1.5 text-[13px] font-semibold text-primary-deep">
                                    {formatPropertyType(property.property_type)}
                                </span>
                                <span className="rounded-full bg-accent-soft px-3 py-1.5 text-[13px] font-semibold text-[#7a5f27]">
                                    {formatCategory(property.property_category)}
                                </span>
                            </div>
                            <Text variant="heading2" className="text-text-primary" as="h1">
                                {title}
                            </Text>
                            {locationLabel && (
                                <p className="flex items-center gap-2 text-base text-text-secondary sm:text-lg">
                                    <MapPinIcon size={18} className="shrink-0" />
                                    {locationLabel}
                                </p>
                            )}
                        </div>

                        <div className="flex flex-wrap gap-2.5">
                            {pdfUrl && isUnlocked && (
                                <a href={pdfUrl} target="_blank" rel="noopener noreferrer" className={pillClass}>
                                    <DownloadSimpleIcon size={18} />
                                    {isArabic ? 'البروشور PDF' : 'Brochure PDF'}
                                </a>
                            )}
                            {pdfUrl && !isUnlocked && (
                                <a href="#unlock" className={pillClass}>
                                    <LockSimpleIcon size={18} />
                                    {isArabic ? 'البروشور PDF' : 'Brochure PDF'}
                                </a>
                            )}
                            <button type="button" onClick={handleShare} className={pillClass}>
                                <ShareNetworkIcon size={18} />
                                {copied ? (isArabic ? 'تم نسخ الرابط' : 'Link copied') : isArabic ? 'مشاركة' : 'Share'}
                            </button>
                        </div>
                    </div>
                </div>

                <PropertyPhotoMosaic images={property.images} title={title} video={property.video} />

                <div className="flex flex-col gap-10 lg:flex-row lg:items-start lg:gap-12">
                    <div className="flex min-w-0 flex-1 flex-col gap-12">
                        <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                            <StatCard
                                icon={RulerIcon}
                                label={property.price_is_starting ? (isArabic ? 'المساحة تبدأ من' : 'Area from') : translateOr('area', 'Area')}
                                value={`${Number(property.property_area).toLocaleString('en-US')} ${isArabic ? 'م²' : 'm²'}`}
                            />
                            <StatCard
                                icon={BuildingsIcon}
                                label={translateOr('type', 'Type')}
                                value={formatPropertyDescription(property.property_description)}
                            />
                            <StatCard icon={TagIcon} label={translateOr('category', 'Category')} value={formatCategory(property.property_category)} />
                            <StatCard
                                icon={CertificateIcon}
                                label={isArabic ? 'ترخيص فال' : 'FAL license'}
                                value={property.advertising_license_number}
                            />
                        </div>

                        {description && (
                            <section className="flex flex-col gap-4">
                                <SectionHeading>{isArabic ? 'عن المشروع' : 'About the property'}</SectionHeading>
                                <PropertyDescription html={description} isLocked={!isUnlocked} />
                            </section>
                        )}

                        {!isUnlocked && (
                            <div id="unlock" className="-mt-6 scroll-mt-28">
                                <PropertyPaywall propertyId={property.id} onUnlock={handleUnlock} />
                            </div>
                        )}

                        {isUnlocked && (
                            <section id="location" className="flex scroll-mt-28 flex-col gap-4">
                                <SectionHeading>{translateOr('location', 'Location')}</SectionHeading>
                                <div className="h-[320px] w-full overflow-hidden rounded-2xl sm:h-[400px]">
                                    <iframe
                                        src={getGoogleMapsEmbedUrl(property.property_location)}
                                        className="h-full w-full border-0"
                                        loading="lazy"
                                        referrerPolicy="no-referrer-when-downgrade"
                                        title={`${isArabic ? 'موقع' : 'Location of'} ${title}`}
                                    />
                                </div>
                                {isUrl(property.property_location) && (
                                    <a
                                        href={property.property_location}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex items-center gap-2 self-start text-[15px] font-medium text-primary-deep hover:text-secondary"
                                    >
                                        <MapPinIcon size={18} />
                                        {translateOr('view_on_maps', 'View on Google Maps')}
                                    </a>
                                )}
                            </section>
                        )}
                    </div>

                    <aside className="flex w-full flex-col gap-4 lg:sticky lg:top-28 lg:w-[340px] lg:shrink-0">
                        <div className="flex flex-col gap-5 rounded-[20px] border border-ui-3 bg-ui-1 p-6 shadow-[0_10px_30px_rgba(18,56,70,0.08)]">
                            <div className="flex flex-col gap-1">
                                {property.price_is_starting && (
                                    <span className="text-sm text-text-secondary">{isArabic ? 'يبدأ من' : 'Starting from'}</span>
                                )}
                                <span className="font-serif text-[34px] leading-tight text-secondary">
                                    <SarAmount value={Math.round(property.price)} locale={currentLocale} />
                                </span>
                            </div>
                            <div className="flex flex-col gap-2.5">
                                <InfoRow label={translateOr('type', 'Type')} value={formatPropertyDescription(property.property_description)} />
                                <InfoRow label={translateOr('category', 'Category')} value={formatCategory(property.property_category)} />
                                <InfoRow label={translateOr('listed_date', 'Listed Date')} value={formatDate(property.created_at)} />
                            </div>
                            <Link
                                href="/contact"
                                className="flex min-h-12 items-center justify-center rounded-full bg-secondary px-5 text-base font-semibold text-ui-1 transition-colors hover:bg-primary-deep"
                            >
                                {translateOr('request_quote', 'Request a quote')}
                            </Link>
                            <a
                                href={whatsappUrl}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="flex min-h-12 items-center justify-center gap-2 rounded-full border border-secondary px-5 text-base font-semibold text-secondary transition-colors hover:bg-secondary hover:text-ui-1"
                            >
                                <WhatsappLogoIcon size={20} />
                                {isArabic ? 'تواصل عبر واتساب' : 'WhatsApp sales'}
                            </a>
                            {!isUnlocked && (pdfUrl || property.property_location) && lockedNote}
                        </div>
                    </aside>
                </div>
            </section>
        </AppLayout>
    );
}
