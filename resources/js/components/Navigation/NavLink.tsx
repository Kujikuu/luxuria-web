import { useTranslations } from '@/hooks/useLocalization';
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import { ArrowLeftIcon, ArrowRightIcon } from '@phosphor-icons/react';
import { motion } from 'framer-motion';
import { ReactNode, useState } from 'react';
import { Text } from '../Typography';

/**
 * Links to other websites (and mail/phone links) must not go through Inertia,
 * which would try to load them as a page of this site.
 */
function isExternalUrl(href: string): boolean {
    return /^(https?:)?\/\//i.test(href) || /^(mailto|tel):/i.test(href);
}

export const NavLink = ({
    children,
    color = 'primary',
    arrow = false,
    className,
    ...linkProps
}: {
    children: ReactNode;
    color?: string;
    arrow?: boolean;
} & Omit<React.ComponentProps<typeof Link>, 'children'>) => {
    const [isHovered, setIsHovered] = useState(false);
    const { isRtl } = useTranslations();
    const ArrowIcon = isRtl ? ArrowRightIcon : ArrowLeftIcon;

    const getDefaultStyling = () => {
        switch (color) {
            case 'primary':
                return 'text-primary-deep group-hover:text-secondary';
            case 'white':
                return 'text-white group-hover:text-primary-soft';
            case 'dark':
                return 'text-secondary group-hover:text-primary-deep';
            default:
                return 'text-white';
        }
    };

    const getDefaultBg = () => {
        switch (color) {
            case 'primary':
                return 'bg-primary';
            case 'white':
                return 'bg-white';
            case 'dark':
                return 'bg-primary';
            default:
                return 'bg-white';
        }
    };

    const linkClassName = cn('group flex w-max flex-col overflow-visible rounded-sm focus-visible:outline-none', className);
    const content = (
        <>
            <div className="flex items-center gap-1 transition-colors duration-300 group-hover:text-primary-deep">
                {arrow && <ArrowIcon className={getDefaultStyling()} size={18} weight="bold" />}
                <Text variant="bodyMedium" className={getDefaultStyling()}>
                    {children}
                </Text>
            </div>
            <motion.div
                className={`h-[1px] ${getDefaultBg()} ${isRtl ? 'origin-right' : 'origin-left'}`}
                initial={{ scaleX: 0, opacity: 0 }}
                animate={{ scaleX: isHovered ? 1 : 0, opacity: isHovered ? 1 : 0 }}
                transition={{ type: 'spring', stiffness: 400, damping: 80, mass: 1 }}
            />
        </>
    );

    const href = typeof linkProps.href === 'string' ? linkProps.href : linkProps.href?.url;

    if (href && isExternalUrl(href)) {
        return (
            <a
                href={href}
                target="_blank"
                rel="noopener noreferrer"
                onMouseEnter={() => setIsHovered(true)}
                onMouseLeave={() => setIsHovered(false)}
                className={linkClassName}
            >
                {content}
            </a>
        );
    }

    return (
        <Link onMouseEnter={() => setIsHovered(true)} onMouseLeave={() => setIsHovered(false)} {...linkProps} className={linkClassName}>
            {content}
        </Link>
    );
};
