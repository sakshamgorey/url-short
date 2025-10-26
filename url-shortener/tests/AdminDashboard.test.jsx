import React from 'react';
import { render, screen } from '@testing-library/react';
import Dashboard from '../resources/js/Pages/Admin/Dashboard';

// Mock the AuthenticatedLayout component
jest.mock('../resources/js/Layouts/AuthenticatedLayout', () => {
    return function MockAuthenticatedLayout({ children, user, header }) {
        return (
            <div data-testid="authenticated-layout">
                {header}
                {children}
            </div>
        );
    };
});

// Mock Inertia Head component
jest.mock('@inertiajs/react', () => ({
    Head: ({ children }) => children,
    Link: ({ children, href, ...props }) => (
        <a href={href} {...props}>{children}</a>
    ),
}));

describe('Admin Dashboard Component', () => {
    const mockAuth = {
        user: {
            id: 1,
            name: 'Admin User',
            email: 'admin@example.com',
        },
    };

    it('renders dashboard with statistics', () => {
        const props = {
            auth: mockAuth,
            totalLinks: 42,
            totalClicks: 1250,
        };

        render(<Dashboard {...props} />);

        expect(screen.getByText('Dashboard')).toBeInTheDocument();
        expect(screen.getByText('Total Links')).toBeInTheDocument();
        expect(screen.getByText('42')).toBeInTheDocument();
        expect(screen.getByText('Total Clicks')).toBeInTheDocument();
        expect(screen.getByText('1250')).toBeInTheDocument();
    });

    it('displays zero values correctly', () => {
        const props = {
            auth: mockAuth,
            totalLinks: 0,
            totalClicks: 0,
        };

        render(<Dashboard {...props} />);

        expect(screen.getByText('0')).toBeInTheDocument();
    });

    it('renders link to view all URLs', () => {
        const props = {
            auth: mockAuth,
            totalLinks: 10,
            totalClicks: 100,
        };

        render(<Dashboard {...props} />);

        const viewAllLink = screen.getByRole('link', { name: 'View All Links' });
        expect(viewAllLink).toBeInTheDocument();
        expect(viewAllLink).toHaveAttribute('href', '/admin/urls');
    });

    it('uses AuthenticatedLayout with correct props', () => {
        const props = {
            auth: mockAuth,
            totalLinks: 5,
            totalClicks: 50,
        };

        render(<Dashboard {...props} />);

        expect(screen.getByTestId('authenticated-layout')).toBeInTheDocument();
    });

    it('displays statistics in cards with proper styling classes', () => {
        const props = {
            auth: mockAuth,
            totalLinks: 15,
            totalClicks: 300,
        };

        render(<Dashboard {...props} />);

        // Check for card styling classes
        const totalLinksCard = screen.getByText('Total Links').closest('div');
        const totalClicksCard = screen.getByText('Total Clicks').closest('div');

        expect(totalLinksCard).toHaveClass('bg-blue-50');
        expect(totalClicksCard).toHaveClass('bg-green-50');
    });
});


