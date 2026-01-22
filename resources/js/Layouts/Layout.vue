<template>
    <div>
        <header class="bg-gray-800 text-white">
            <nav class="flex items-center justify-between p-4 max-w-7xl mx-auto">
            <div class="space-x-4">
                <Link href="/">Home</Link>
                <Link href="/about">About</Link>
            </div>
            </nav>
        </header>
        <main class="p-4">
            <slot />
        </main>
    </div>
</template>



