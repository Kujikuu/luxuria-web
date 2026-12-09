import WhatsAppIcon from '@/components/WhatsAppIcon';
import AppLayoutTemplate from '@/layouts/app/app-header-layout';
import { CONTACT_WHATSAPP_URL } from '@/lib/contact';
import { ReactNode } from 'react';

interface AppLayoutProps {
    children: ReactNode;
    color?: string;
    section?: string;
}

export default ({ children, ...props }: AppLayoutProps) => (
    <AppLayoutTemplate {...props}>
        {children}
        <WhatsAppIcon href={CONTACT_WHATSAPP_URL} />
    </AppLayoutTemplate>
);
