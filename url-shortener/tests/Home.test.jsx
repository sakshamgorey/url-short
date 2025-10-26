import React from 'react';
import { render, screen, fireEvent, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import Home from '../resources/js/Pages/Home';

// Mock the useForm hook
const mockUseForm = {
    data: { long_url: '' },
    setData: jest.fn(),
    post: jest.fn(),
    processing: false,
    reset: jest.fn(),
};

jest.mock('@inertiajs/react', () => ({
    useForm: () => mockUseForm,
}));

describe('Home Component', () => {
    beforeEach(() => {
        jest.clearAllMocks();
    });

    it('renders the URL shortener form', () => {
        render(<Home flash={{}} errors={{}} />);
        
        expect(screen.getByText('URL Shortener')).toBeInTheDocument();
        expect(screen.getByText('Shorten your long URLs quickly and easily')).toBeInTheDocument();
        expect(screen.getByLabelText('Enter URL')).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Shorten URL' })).toBeInTheDocument();
    });

    it('allows user to type in the URL input', async () => {
        const user = userEvent.setup();
        render(<Home flash={{}} errors={{}} />);
        
        const urlInput = screen.getByLabelText('Enter URL');
        await user.type(urlInput, 'https://example.com');
        
        expect(mockUseForm.setData).toHaveBeenCalledWith('long_url', 'https://example.com');
    });

    it('submits the form when shorten button is clicked', async () => {
        const user = userEvent.setup();
        render(<Home flash={{}} errors={{}} />);
        
        const submitButton = screen.getByRole('button', { name: 'Shorten URL' });
        await user.click(submitButton);
        
        expect(mockUseForm.post).toHaveBeenCalledWith('/shorten', {
            onSuccess: expect.any(Function),
        });
    });

    it('shows processing state when form is being submitted', () => {
        mockUseForm.processing = true;
        render(<Home flash={{}} errors={{}} />);
        
        expect(screen.getByText('Shortening...')).toBeInTheDocument();
        expect(screen.getByRole('button')).toBeDisabled();
    });

    it('displays shortened URL when flash.shortUrl is provided', () => {
        const shortUrl = 'http://localhost:8003/abc123';
        render(<Home flash={{ shortUrl }} errors={{}} />);
        
        expect(screen.getByText('Your shortened URL:')).toBeInTheDocument();
        expect(screen.getByDisplayValue(shortUrl)).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Copy' })).toBeInTheDocument();
    });

    it('does not display result section when no shortUrl is provided', () => {
        render(<Home flash={{}} errors={{}} />);
        
        expect(screen.queryByText('Your shortened URL:')).not.toBeInTheDocument();
    });

    it('displays validation errors when provided', () => {
        const errors = { long_url: 'The URL field is required.' };
        render(<Home flash={{}} errors={errors} />);
        
        expect(screen.getByText('The URL field is required.')).toBeInTheDocument();
    });

    it('copies URL to clipboard when copy button is clicked', async () => {
        const user = userEvent.setup();
        const shortUrl = 'http://localhost:8003/abc123';
        render(<Home flash={{ shortUrl }} errors={{}} />);
        
        const copyButton = screen.getByRole('button', { name: 'Copy' });
        await user.click(copyButton);
        
        expect(navigator.clipboard.writeText).toHaveBeenCalledWith(shortUrl);
    });

    it('shows copied state after successful copy', async () => {
        const user = userEvent.setup();
        const shortUrl = 'http://localhost:8003/abc123';
        render(<Home flash={{ shortUrl }} errors={{}} />);
        
        const copyButton = screen.getByRole('button', { name: 'Copy' });
        await user.click(copyButton);
        
        await waitFor(() => {
            expect(screen.getByText('Copied!')).toBeInTheDocument();
        });
    });

    it('handles clipboard API failure gracefully', async () => {
        const user = userEvent.setup();
        const shortUrl = 'http://localhost:8003/abc123';
        
        // Mock clipboard API to reject
        navigator.clipboard.writeText.mockRejectedValueOnce(new Error('Clipboard access denied'));
        
        render(<Home flash={{ shortUrl }} errors={{}} />);
        
        const copyButton = screen.getByRole('button', { name: 'Copy' });
        await user.click(copyButton);
        
        // Should not show "Copied!" state on failure
        expect(screen.queryByText('Copied!')).not.toBeInTheDocument();
    });
});


