export default function FramedNotice() {
  return (
    <main className="min-h-screen flex flex-col items-center justify-center gap-4 p-6 text-center bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100">
      <h1 className="text-xl font-bold">CR8 Admin can't be used inside another page</h1>
      <a
        href="/"
        target="_blank"
        rel="noopener noreferrer"
        className="text-purple-700 underline hover:text-purple-900 dark:text-purple-300 dark:hover:text-purple-200"
      >
        Open CR8 Admin in a new tab
      </a>
    </main>
  );
}
