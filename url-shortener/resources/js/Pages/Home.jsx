import { useState } from 'react';
import { useForm } from '@inertiajs/react';

export default function Home({ flash, errors }) {
    const [copied, setCopied] = useState(false);
    
    const { data, setData, post, processing, reset } = useForm({
        long_url: '',
    });
    
    const handleSubmit = (e) => {
        e.preventDefault();
        post('/shorten', {
            onSuccess: () => {
                reset('long_url');
            },
        });
    };
    
    const copyToClipboard = async (text) => {
        try {
            await navigator.clipboard.writeText(text);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch (err) {
            console.error('Failed to copy: ', err);
        }
    };
    
    return (
        <div className="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
            <div className="sm:mx-auto sm:w-full sm:max-w-md">
                <h2 className="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    URL Shortener
                </h2>
                <p className="mt-2 text-center text-sm text-gray-600">
                    Shorten your long URLs quickly and easily
                </p>
            </div>

            <div className="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
                <div className="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                    <form className="space-y-6" onSubmit={handleSubmit}>
                        <div>
                            <label htmlFor="long_url" className="block text-sm font-medium text-gray-700">
                                Enter URL
                            </label>
                            <div className="mt-1">
                                <input
                                    id="long_url"
                                    name="long_url"
                                    type="url"
                                    required
                                    className="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    placeholder="https://example.com"
                                    value={data.long_url}
                                    onChange={(e) => setData('long_url', e.target.value)}
                                />
                                {errors.long_url && (
                                    <p className="mt-2 text-sm text-red-600">{errors.long_url}</p>
                                )}
                            </div>
                        </div>

                        <div>
                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                            >
                                {processing ? 'Shortening...' : 'Shorten URL'}
                            </button>
                        </div>
                    </form>

                    {flash.shortUrl && (
                        <div className="mt-6 p-4 bg-green-50 border border-green-200 rounded-md">
                            <h3 className="text-sm font-medium text-green-800 mb-2">
                                Your shortened URL:
                            </h3>
                            <div className="flex items-center space-x-2">
                                <input
                                    type="text"
                                    value={flash.shortUrl}
                                    readOnly
                                    className="flex-1 px-3 py-2 border border-gray-300 rounded-md bg-white text-sm"
                                />
                                <button
                                    onClick={() => copyToClipboard(flash.shortUrl)}
                                    className="px-3 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                                >
                                    {copied ? 'Copied!' : 'Copy'}
                                </button>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}
