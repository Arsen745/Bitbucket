export default function NewsCard({ news }) {
    return (
        <a
            href={news.url}
            target="_blank"
            rel="noopener noreferrer"
            className="group flex flex-col overflow-hidden rounded-lg bg-white shadow-sm transition hover:shadow-md"
        >
            {news.image ? (
                <div className="aspect-video overflow-hidden bg-gray-100">
                    <img
                        src={news.image}
                        alt={news.title}
                        loading="lazy"
                        className="h-full w-full object-cover transition group-hover:scale-105"
                    />
                </div>
            ) : (
                <div className="flex aspect-video items-center justify-center bg-gray-100">
                    <svg className="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
            )}
            <div className="flex flex-1 flex-col p-4">
                <h2 className="text-sm font-semibold leading-snug text-gray-900 group-hover:text-blue-600 transition-colors">
                    {news.title}
                </h2>
                <p className="mt-2 text-xs text-gray-400">{news.date}</p>
            </div>
        </a>
    );
}
