import PropertyGallery from '@/components/PropertyGallery';
import { Dialog, DialogContent, DialogTitle } from '@/components/ui/dialog';
import { useLocale } from '@/hooks/useLocalization';
import { PlayIcon, SquaresFourIcon } from '@phosphor-icons/react';
import { useState } from 'react';

interface PropertyPhotoMosaicProps {
    images: string[];
    title: string;
    video?: string;
}

const MOSAIC_SIZE = 5;
const PLACEHOLDER_IMAGE = '/assets/images/img-placeholder.png';

export default function PropertyPhotoMosaic({ images, title, video }: PropertyPhotoMosaicProps) {
    const { isArabic } = useLocale();
    const [openAt, setOpenAt] = useState<number | null>(null);
    const [isVideoOpen, setIsVideoOpen] = useState(false);
    const photos = images.length > 0 ? images : [PLACEHOLDER_IMAGE];
    const tiles = photos.slice(0, MOSAIC_SIZE);
    const isMosaic = tiles.length >= 3;

    const pillClass = 'inline-flex min-h-11 items-center gap-2 rounded-full px-4 text-sm font-semibold shadow-md transition-colors sm:text-base';

    return (
        <div className="relative w-full overflow-hidden rounded-[20px]">
            <div className={isMosaic ? 'grid grid-cols-1 gap-3 md:h-[492px] md:grid-cols-4 md:grid-rows-2' : 'grid grid-cols-1'}>
                {tiles.map((photo, index) => (
                    <button
                        key={photo + index}
                        type="button"
                        onClick={() => setOpenAt(index)}
                        aria-label={`${isArabic ? 'عرض الصورة' : 'Open photo'} ${index + 1}`}
                        className={`group relative overflow-hidden ${
                            index === 0
                                ? isMosaic
                                    ? 'h-[300px] sm:h-[400px] md:col-span-2 md:row-span-2 md:h-full'
                                    : 'h-[300px] sm:h-[420px] md:h-[520px]'
                                : 'hidden md:block'
                        }`}
                    >
                        <img
                            src={photo}
                            alt={index === 0 ? title : ''}
                            loading={index === 0 ? 'eager' : 'lazy'}
                            className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                        />
                    </button>
                ))}
            </div>

            <div className="pointer-events-none absolute inset-x-4 bottom-4 flex flex-wrap justify-between gap-3">
                {video ? (
                    <button
                        type="button"
                        onClick={() => setIsVideoOpen(true)}
                        className={`${pillClass} pointer-events-auto bg-secondary/85 text-ui-1 hover:bg-secondary`}
                    >
                        <PlayIcon size={18} weight="fill" />
                        {isArabic ? 'شاهد الفيديو' : 'Watch video'}
                    </button>
                ) : (
                    <span />
                )}
                {photos.length > 1 && (
                    <button
                        type="button"
                        onClick={() => setOpenAt(0)}
                        className={`${pillClass} pointer-events-auto bg-ui-1 text-secondary hover:bg-ui-2`}
                    >
                        <SquaresFourIcon size={18} />
                        {isArabic ? `كل الصور (${photos.length})` : `All ${photos.length} photos`}
                    </button>
                )}
            </div>

            <Dialog open={openAt !== null} onOpenChange={(open) => !open && setOpenAt(null)}>
                <DialogContent className="w-[min(96vw,1200px)] max-w-none rounded-2xl border-0 bg-[#0c1a20] p-3 shadow-2xl sm:max-w-none sm:p-4 [&>button:last-child]:text-ui-1 [&>button:last-child]:opacity-90">
                    <DialogTitle className="sr-only">{title}</DialogTitle>
                    {openAt !== null && (
                        <PropertyGallery
                            images={photos}
                            title={title}
                            startIndex={openAt}
                            imageClassName="h-[60vh] sm:h-[72vh] bg-[#0c1a20] object-contain"
                        />
                    )}
                </DialogContent>
            </Dialog>

            {video && (
                <Dialog open={isVideoOpen} onOpenChange={setIsVideoOpen}>
                    <DialogContent className="w-[min(96vw,1200px)] max-w-none rounded-2xl border-0 bg-[#0c1a20] p-3 shadow-2xl sm:max-w-none sm:p-4 [&>button:last-child]:text-ui-1 [&>button:last-child]:opacity-90">
                        <DialogTitle className="sr-only">{isArabic ? `فيديو ${title}` : `${title} video`}</DialogTitle>
                        {isVideoOpen && (
                            <video src={video} poster={photos[0]} controls autoPlay playsInline className="max-h-[78vh] w-full rounded-xl bg-black" />
                        )}
                    </DialogContent>
                </Dialog>
            )}
        </div>
    );
}
