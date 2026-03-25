import { useState, useEffect, useCallback } from 'react';
import { router } from '@inertiajs/react';
import NewsCard from '../../Components/NewsCard';

export default function Index({ news, filters }) {
    const [date, setDate] = useState(filters.date);
    const [search, setSearch] = useState(filters.search);

    const fetchNews = useCallback((params) => {
        router.get('/', params, {
            preserveState: true,
            preserveScroll: true,
        });
    }, []);

    useEffect(() => {
        const timeout = setTimeout(() => {
            fetchNews({ date, search: search || undefined });
        }, 400);

        return () => clearTimeout(timeout);
    }, [search]);

    const handleDateChange = (e) => {
        const newDate = e.target.value;
        setDate(newDate);
        fetchNews({ date: newDate, search: search || undefined });
    };

    return (
        <div className="min-h-screen bg-gray-50">
            <header className="bg-white shadow-sm">
                <div className="mx-auto max-w-6xl px-4 py-6">
                    <h1 className="text-2xl font-bold text-gray-900">
                        News Portal
                    </h1>
                    <p className="mt-1 text-sm text-gray-500">
                        Source: kaktus.media
                    </p>
                </div>
            </header>

            <main className="mx-auto max-w-6xl px-4 py-8">
                <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div>
                        <label htmlFor="date" className="block text-sm font-medium text-gray-700 mb-1">
                            Date
                        </label>
                        <input
                            id="date"
                            type="date"
                            value={date}
                            onChange={handleDateChange}
                            className="rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                        />
                    </div>
                    <div className="flex-1">
                        <label htmlFor="search" className="block text-sm font-medium text-gray-700 mb-1">
                            Search by title
                        </label>
                        <input
                            id="search"
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Enter keywords..."
                            className="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                        />
                    </div>
                </div>

                {news.length === 0 ? (
                    <div className="rounded-lg bg-white p-12 text-center shadow-sm">
                        <p className="text-gray-500">No news found for the selected date and filters.</p>
                    </div>
                ) : (
                    <>
                        <p className="mb-4 text-sm text-gray-500">
                            Found: {news.length} article{news.length !== 1 ? 's' : ''}
                        </p>
                        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            {news.map((item, index) => (
                                <NewsCard key={index} news={item} />
                            ))}
                        </div>
                    </>
                )}
            </main>
        </div>
    );
}
