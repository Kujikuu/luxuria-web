/**
 * Grid columns for a list of property cards: one card takes the full width,
 * two share it in halves, three or more use the regular three-column grid.
 */
export function propertyGridClass(count: number): string {
    if (count <= 1) {
        return 'grid-cols-1';
    }

    if (count === 2) {
        return 'grid-cols-1 md:grid-cols-2';
    }

    return 'grid-cols-1 md:grid-cols-2 xl:grid-cols-3';
}
