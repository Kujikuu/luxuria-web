import SarAmount from '@/components/SarAmount';
import { useLocale, useTranslations } from '@/hooks/useLocalization';
import { Link } from '@inertiajs/react';
import { RulerIcon } from '@phosphor-icons/react';
import { motion } from 'motion/react';
import { useEffect, useState } from 'react';
import { Text } from '../Typography';

const CARD_PHOTO_LIMIT = 3;
const CARD_PHOTO_INTERVAL_MS = 1200;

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

    return (
        <Link href={href}>
            <motion.div
                className="w-full overflow-hidden rounded-2xl border border-ui-3 bg-ui-2"
                onHoverStart={() => setIsHovered(true)}
                onHoverEnd={() => setIsHovered(false)}
            >
                <div className="relative h-64 w-full overflow-hidden rounded-2xl sm:h-72 md:h-80">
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
                    className="flex flex-col gap-3 px-4 pt-4 pb-4 sm:px-[18px] sm:pt-[18px] sm:pb-6"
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
                    <Text variant="bodyLarge" className="truncate text-text-secondary">
                        {isArabic && name_ar ? name_ar : name}
                    </Text>
                    <Text variant="heading4" className="text-text-primary">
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
                                {area} m²
                            </Text>
                            <Text variant="bodyMedium" className="xs:hidden block">
                                {area}
                            </Text>
                        </div>
                    </div>
                </motion.div>
            </motion.div>
        </Link>
    );
}
