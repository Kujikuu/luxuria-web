import { useTranslations } from '@/hooks/useLocalization';
import Button from '../Buttons/Button';
import PropertyCard from '../Cards/PropertyCard';
import { propertyGridClass } from '../Cards/propertyGrid';
import PropertiesEmptyState from '../PropertiesEmptyState';
import { Text } from '../Typography';

interface Property {
    id: number;
    title: string;
    title_ar?: string;
    slug: string;
    property_type: string;
    property_area: number;
    images: string[];
    price: number;
    price_is_starting?: boolean;
    featured?: boolean;
    description?: string;
    description_ar?: string;
    property_location_ar?: string;
}

interface HomePropertiesProps {
    properties: Property[];
}

export default function HomeProperties({ properties }: HomePropertiesProps) {
    const { t } = useTranslations('components');

    return (
        <section
            id="nav"
            className="relative mx-auto flex w-full max-w-6xl flex-col items-center gap-6 px-4 py-8 sm:gap-8 sm:px-6 sm:py-12 md:gap-10 md:px-10 md:pt-36 md:pb-24"
        >
            {/* Header */}
            <div className="flex h-fit w-full flex-col gap-4 sm:gap-6 xl:flex-row">
                <Text variant="heading3" className="w-full text-center text-text-primary sm:text-start">
                    {t('find_homes_header') || 'Find homes that perfectly match your lifestyle'}
                </Text>

                <div className="flex w-full flex-col items-start justify-start xl:items-end">
                    <Button text={t('view_all') || 'View all'} variant="secondary" href="/properties" />
                </div>
            </div>

            {/* Container */}
            <div className="w-full">
                {properties.length > 0 ? (
                    <div className={`relative grid w-full gap-4 sm:gap-6 ${propertyGridClass(properties.length)}`}>
                        {properties.map((property) => (
                            <PropertyCard
                                key={property.id}
                                href={`/properties/${property.slug}`}
                                img={property.images[0] || '/assets/images/img-placeholder.png'}
                                images={property.images}
                                name={property.title}
                                name_ar={property.title_ar}
                                price={property.price}
                                priceIsStarting={property.price_is_starting}
                                wide={properties.length === 1}
                                featured={!!property.featured}
                                description={property.description}
                                description_ar={property.description_ar}
                                location_ar={property.property_location_ar}
                                area={property.property_area}
                                propertyType={property.property_type}
                            />
                        ))}
                    </div>
                ) : (
                    <PropertiesEmptyState />
                )}
            </div>
        </section>
    );
}
