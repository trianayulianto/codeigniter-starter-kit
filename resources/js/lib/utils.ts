import { InertiaLinkProps } from '@inertiajs/react';
import { type ClassValue, clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

/**
 * Type for CodeIgniter DateTime object format from backend
 */
export type CodeIgniterDateTime = {
    date: string;
    timezone_type?: number;
    timezone?: string;
};

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function isSameUrl(
    url1: NonNullable<InertiaLinkProps['href']>,
    url2: NonNullable<InertiaLinkProps['href']>,
) {
    return resolveUrl(url1) === resolveUrl(url2);
}

export function resolveUrl(url: NonNullable<InertiaLinkProps['href']>): string {
    return typeof url === 'string' ? url : url.url;
}

/**
 * Format date from backend response
 * Handles string dates, Date objects, and DateTime objects from CodeIgniter
 */
export function formatDate(date: string | Date | CodeIgniterDateTime | null | undefined, options?: Intl.DateTimeFormatOptions): string | null {
    if (!date) return null;

    let dateObj: Date;
    
    // Handle CodeIgniter DateTime object format: { date: "2025-12-03 13:49:08.000000", timezone_type: 3, timezone: "UTC" }
    if (typeof date === 'object' && 'date' in date && typeof date.date === 'string') {
        // Remove microseconds from datetime string
        const cleanDate = date.date.replace(/\.\d+$/, '');
        dateObj = new Date(cleanDate);
    } else if (typeof date === 'string') {
        // Handle simple string format
        const cleanDate = date.replace(/\.\d+$/, '');
        dateObj = new Date(cleanDate);
    } else {
        // Already a Date object
        dateObj = date as Date;
    }

    // Check if date is valid
    if (isNaN(dateObj.getTime())) return null;

    return dateObj.toLocaleString(undefined, {
        year: 'numeric',
        month: 'numeric',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        ...options,
    });
}

/**
 * Format date to date only (without time)
 */
export function formatDateOnly(date: string | Date | CodeIgniterDateTime | null | undefined): string | null {
    return formatDate(date, {
        hour: undefined,
        minute: undefined,
    });
}
