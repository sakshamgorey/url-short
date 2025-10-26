import React from 'react';
import { render, screen, fireEvent } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import Index from '../resources/js/Pages/Admin/Urls/Index';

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

// Mock Inertia components
jest.mock('@inertiajs/react', () => ({
    Head: ({ children }) => children,
    Link: ({ children, href, ...props }) => (
        <a href={href} {...props}>{children}</a>
    ),
    router: {
        get: jest.fn(),
        delete: jest.fn(),
    },
}));

describe('Admin URLs Index Component', () => {
    const mockAuth = {
        user: {
            id: 1,
            name: 'Admin User',
            email: 'admin@example.com',
        },
    };

    const mockUrls = {
        data: [
            {
                id: 1,
                short_code: 'abc123',
                long_url: 'https://example.com',
                clicks: 5,
                created_at: '2025-01-15T10:00:00Z',
            },
            {
                id: 2,
                short_code: 'def456',
                long_url: 'https://github.com',
                clicks: 12,
                created_at: '2025-01-14T15:30:00Z',
            },
        ],
        links: [
            { url: null, label: '&laquo; Previous', active: false },
            { url: '/admin/urls?page=2', label: '1', active: true },
            { url: '/admin/urls?page=2', label: '2', active: false },
            { url: '/admin/urls?page=2', label: 'Next &raquo;', active: false },
        ],
        from: 1,
        to: 2,
        total: 2,
    };

    it('renders the URLs table with headers', () => {
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        expect(screen.getByText('All Links')).toBeInTheDocument();
        expect(screen.getByText('Short Code')).toBeInTheDocument();
        expect(screen.getByText('Long URL')).toBeInTheDocument();
        expect(screen.getByText('Clicks')).toBeInTheDocument();
        expect(screen.getByText('Created At')).toBeInTheDocument();
        expect(screen.getByText('Actions')).toBeInTheDocument();
    });

    it('displays URL data in table rows', () => {
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        expect(screen.getByText('abc123')).toBeInTheDocument();
        expect(screen.getByText('https://example.com')).toBeInTheDocument();
        expect(screen.getByText('5')).toBeInTheDocument();
        expect(screen.getByText('def456')).toBeInTheDocument();
        expect(screen.getByText('https://github.com')).toBeInTheDocument();
        expect(screen.getByText('12')).toBeInTheDocument();
    });

    it('truncates long URLs', () => {
        const longUrl = 'https://very-long-domain-name-that-should-be-truncated.com/very/long/path';
        const urlsWithLongUrl = {
            ...mockUrls,
            data: [{
                ...mockUrls.data[0],
                long_url: longUrl,
            }],
        };

        render(
            <Index
                auth={mockAuth}
                urls={urlsWithLongUrl}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        // Should show truncated version
        expect(screen.getByText(/https:\/\/very-long-domain-name-that-should-be-truncated\.com\.\.\./)).toBeInTheDocument();
    });

    it('handles sorting when column headers are clicked', async () => {
        const user = userEvent.setup();
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        const clicksHeader = screen.getByText('Clicks');
        await user.click(clicksHeader);

        expect(require('@inertiajs/react').router.get).toHaveBeenCalledWith('/admin/urls', {
            sort: 'clicks',
            direction: 'asc',
        });
    });

    it('shows correct sort direction indicators', () => {
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="clicks"
                sortDirection="desc"
            />
        );

        const clicksHeader = screen.getByText('Clicks');
        expect(clicksHeader).toHaveTextContent('↓');
    });

    it('handles delete button clicks with confirmation', async () => {
        const user = userEvent.setup();
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        const deleteButtons = screen.getAllByText('Delete');
        await user.click(deleteButtons[0]);

        expect(require('@inertiajs/react').router.delete).toHaveBeenCalledWith('/admin/urls/1');
    });

    it('renders pagination links', () => {
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        expect(screen.getByText('Showing 1 to 2 of 2 results')).toBeInTheDocument();
        expect(screen.getByText('1')).toBeInTheDocument();
        expect(screen.getByText('2')).toBeInTheDocument();
    });

    it('shows active pagination link with correct styling', () => {
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        const activeLink = screen.getByText('1');
        expect(activeLink).toHaveClass('bg-indigo-600', 'text-white');
    });

    it('handles empty URLs list', () => {
        const emptyUrls = {
            data: [],
            links: [],
            from: 0,
            to: 0,
            total: 0,
        };

        render(
            <Index
                auth={mockAuth}
                urls={emptyUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        expect(screen.getByText('All Links')).toBeInTheDocument();
        expect(screen.getByText('Short Code')).toBeInTheDocument();
        // Table headers should still be present
        expect(screen.getByText('Long URL')).toBeInTheDocument();
    });

    it('formats dates correctly', () => {
        render(
            <Index
                auth={mockAuth}
                urls={mockUrls}
                sortBy="created_at"
                sortDirection="desc"
            />
        );

        // Should show formatted date
        expect(screen.getByText(/1\/15\/2025/)).toBeInTheDocument();
    });
});


