<div x-show="show" x-transition:enter="transition transform ease-out duration-500"
    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition transform ease-in duration-500" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    class="fixed bottom-6 right-6 w-80 rounded-lg shadow-lg flex items-center space-x-4 bg-white border border-gray-300">
    <!-- Aksen kiri -->
    <div class="w-2 h-full absolute rounded-l-lg"
        :class="{
            'bg-success-500': type === 'success',
            'bg-warning-500': type === 'warning',
            'bg-danger-500': type === 'error',
            'bg-blue-500': type === 'info',
        }">
        &nbsp;</div>
    <!-- Konten Toast -->
    <div class="flex flex-col py-2">
        <h3 class="font-semibold" x-text="title"
            :class="{
                'text-success-500': type === 'success',
                'text-warning-500': type === 'warning',
                'text-danger-500': type === 'error',
                'text-blue-500': type === 'info',
            }">
        </h3>
        <p x-text="message" class="text-sm"></p>
    </div>
</div>
