import { useTranslations } from '@/hooks/useLocalization';
import Button from '../Buttons/Button';
import PropertyCard from '../Cards/PropertyCard';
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
                    <div className="relative grid w-full grid-cols-1 gap-4 sm:gap-6 md:grid-cols-2 xl:grid-cols-3">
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
                                area={property.property_area}
                                propertyType={property.property_type}
                            />
                        ))}
                    </div>
                ) : (
                    <div className="flex flex-col items-center justify-center py-16">
                        <Text variant="heading4" className="mb-4 text-text-primary">
                            {t('no_properties_available') || 'No properties available'}
                        </Text>
                        <Text variant="bodyLarge" className="text-center text-text-secondary">
                            {t('check_back_soon') || 'Check back soon for new property listings'}
                        </Text>
                    </div>
                )}
            </div>
        </section>
    );
}
