import { Link } from "@inertiajs/react";
import { Text } from "../Typography";

interface AgentCardProps {
    img?: string;
    role?: string;
    title?: string;
    href?: string;
}

export default function AgentCard({ img, role, title, href }: AgentCardProps) {
    const card = (
        <div className="flex flex-col gap-4 sm:gap-6 pb-4 sm:pb-6 bg-ui-2 border-ui-3 md:bg-ui-2/0 border md:border-ui-3/0 rounded-2xl overflow-hidden group hover:bg-ui-2 hover:border-ui-3 transition-colors duration-400">
            <div className="flex aspect-square w-full rounded-2xl shadow-md overflow-hidden">
                <img src={img || "https://placehold.co/150"} alt={title || "Team member"} className="object-cover w-full h-full md:group-hover:scale-105 transition-transform duration-400" />
            </div>

            <div className="flex flex-col gap-1.5 sm:gap-3 px-3 sm:px-6 md:group-hover:px-6 transition-padding duration-400">
                <Text variant="heading4" className="text-base text-text-primary sm:text-xl">{title || "High-End Properties"}</Text>
                <Text variant="bodyMedium" className="text-sm text-text-secondary sm:text-base">{role}</Text>
            </div>
        </div>
    );

    return href ? <Link href={href}>{card}</Link> : card;
}
