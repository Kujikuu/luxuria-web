import SarAmount from '@/components/SarAmount';
import { useLocale, useTranslations } from '@/hooks/useLocalization';
import { Link } from '@inertiajs/react';
import { RulerIcon, StarIcon } from '@phosphor-icons/react';
import { motion } from 'motion/react';
import { useEffect, useState } from 'react';
import { Text } from '../Typography';

const CARD_PHOTO_LIMIT = 3;
const CARD_PHOTO_INTERVAL_MS = 1200;

const EXCERPT_LENGTH = 220;

function toExcerpt(html: string | undefined): string {
    const text = (html ?? '')
        .replace(/<[^>]+>/g, ' ')
        .replace(/&nbsp;/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();

    return text.length > EXCERPT_LENGTH ? `${text.slice(0, EXCERPT_LENGTH).trimEnd()}…` : text;
}

const Divider = () => <div className="h-5 w-[1px] bg-ui-3"></div>;

interface PropertyCardProps {
    href: string;
    img: string;
    images?: string[];
    name: string;
    name_ar?: string;
    price: number;
    priceIsStarting?: boolean;
    area: number;
    propertyType: string;
    wide?: boolean;
    featured?: boolean;
    description?: string;
    description_ar?: string;
    location_ar?: string;
}

export default function PropertyCard({
    href,
    img,
    images = [],
    name,
    name_ar,
    price,
    priceIsStarting = false,
    area,
    propertyType,
    wide = false,
    featured = false,
    description,
    description_ar,
    location_ar,
}: PropertyCardProps) {
    const [isHovered, setIsHovered] = useState(false);
    const [photoIndex, setPhotoIndex] = useState(0);
    const photos = images.length > 0 ? images.slice(0, CARD_PHOTO_LIMIT) : [img];
    const canCycle = photos.length > 1;

    useEffect(() => {
        if (!isHovered || !canCycle) {
            setPhotoIndex(0);
            return;
        }

        const timer = window.setInterval(() => {
            setPhotoIndex((current) => (current + 1) % photos.length);
        }, CARD_PHOTO_INTERVAL_MS);

        return () => window.clearInterval(timer);
    }, [isHovered, canCycle, photos.length]);
    const { currentLocale, isArabic } = useLocale();
    const { t } = useTranslations('components');
    const excerpt = wide ? toExcerpt(isArabic && description_ar ? description_ar : description) : '';

    return (
        <Link href={href} className="group block">
            <motion.div
                className={`w-full overflow-hidden rounded-2xl border border-ui-3 bg-ui-2 ${wide ? 'md:flex md:items-stretch' : ''}`}
                onHoverStart={() => setIsHovered(true)}
                onHoverEnd={() => setIsHovered(false)}
            >
                <div className={`relative h-64 w-full overflow-hidden rounded-2xl sm:h-72 ${wide ? 'md:h-[440px] md:w-3/5 md:shrink-0' : 'md:h-80'}`}>
                    <motion.div
                        className="relative h-full w-full shadow-md"
                        animate={{
                            scale: isHovered ? 1.05 : 1,
                        }}
                        transition={{
                            type: 'spring',
                            stiffness: 300,
                            damping: 30,
                            mass: 0.8,
                        }}
                    >
                        {photos.map((photo, index) => (
                            <img
                                key={photo + index}
                                className={`absolute inset-0 h-full w-full object-cover transition-opacity duration-500 ${index === photoIndex ? 'opacity-100' : 'opacity-0'}`}
                                src={photo}
                                alt={index === 0 ? 'Listing' : ''}
                                loading={index === 0 ? 'eager' : 'lazy'}
                            />
                        ))}
                    </motion.div>
                    {featured && (
                        <span className="absolute start-3 top-3 z-10 inline-flex items-center gap-1.5 rounded-full bg-accent-primary px-3 py-1.5 text-[13px] font-semibold text-secondary shadow-md">
                            <StarIcon size={14} weight="fill" />
                            {isArabic ? 'مميز' : 'Featured'}
                        </span>
                    )}
                    {canCycle && (
                        <div className="absolute inset-x-0 bottom-3 flex justify-center gap-1.5">
                            {photos.map((photo, index) => (
                                <span
                                    key={photo + index}
                                    className={`h-1.5 rounded-full bg-white shadow transition-all duration-300 ${index === photoIndex ? 'w-5 opacity-100' : 'w-1.5 opacity-60'}`}
                                />
                            ))}
                        </div>
                    )}
                </div>
                <motion.div
                    className={`flex flex-col gap-3 px-4 pt-4 pb-4 sm:px-[18px] sm:pt-[18px] sm:pb-6 ${wide ? 'md:flex-1 md:justify-center md:gap-5 md:p-10' : ''}`}
                    animate={{
                        x: isHovered ? 6 : 0,
                        y: isHovered ? 6 : 0,
                    }}
                    transition={{
                        type: 'spring',
                        stiffness: 400,
                        damping: 80,
                        mass: 1,
                    }}
                >
                    <Text variant={wide ? 'heading3' : 'bodyLarge'} className={wide ? 'text-text-primary' : 'truncate text-text-secondary'}>
                        {isArabic && name_ar ? name_ar : name}
                    </Text>
                    {wide && isArabic && location_ar && <p className="hidden text-base text-text-secondary md:block">{location_ar}</p>}
                    {wide && excerpt && <p className="hidden max-w-xl text-base leading-relaxed text-text-secondary md:line-clamp-3">{excerpt}</p>}
                    <Text variant={wide ? 'heading3' : 'heading4'} className="text-text-primary">
                        {priceIsStarting && (
                            <span className="me-1.5 text-base font-normal text-text-secondary">{isArabic ? 'يبدأ من' : 'Starting from'}</span>
                        )}
                        <SarAmount value={Math.round(price)} locale={currentLocale} />
                    </Text>
                    <div className="flex items-center gap-3 text-sm sm:gap-4 sm:text-base md:gap-6">
                        <div className="flex items-center gap-1.5 text-text-secondary">
                            <Text variant="bodyMedium" className="capitalize">
                                {t(`property_type_${propertyType}`) || propertyType.replace('_', ' ')}
                            </Text>
                        </div>
                        <Divider />
                        <div className="flex items-center gap-1.5 text-text-secondary">
                            <RulerIcon size={15} />
                            <Text variant="bodyMedium" className="xs:block hidden">
                                {Number(area).toLocaleString('en-US')} m²
                            </Text>
                            <Text variant="bodyMedium" className="xs:hidden block">
                                {Number(area).toLocaleString('en-US')}
                            </Text>
                        </div>
                    </div>
                    {wide && (
                        <span className="mt-2 hidden w-fit items-center rounded-full bg-secondary px-6 py-3 text-base font-semibold text-ui-1 transition-colors group-hover:bg-primary-deep md:inline-flex">
                            {isArabic ? 'عرض التفاصيل' : 'View details'}
                        </span>
                    )}
                </motion.div>
            </motion.div>
        </Link>
    );
}
