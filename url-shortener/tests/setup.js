import '@testing-library/jest-dom';

// Mock Inertia.js
jest.mock('@inertiajs/react', () => ({
    useForm: jest.fn(() => ({
        data: { long_url: '' },
        setData: jest.fn(),
        post: jest.fn(),
        processing: false,
        reset: jest.fn(),
    })),
    Head: ({ children }) => children,
    Link: ({ children, href, ...props }) => (
        <a href={href} {...props}>{children}</a>
    ),
    router: {
        get: jest.fn(),
        post: jest.fn(),
        delete: jest.fn(),
    },
}));

// Mock clipboard API
Object.assign(navigator, {
    clipboard: {
        writeText: jest.fn(() => Promise.resolve()),
    },
});

// Mock window.confirm
Object.defineProperty(window, 'confirm', {
    value: jest.fn(() => true),
    writable: true,
});


