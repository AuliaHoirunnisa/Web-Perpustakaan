@props(['headers' => []])

<div class="surface-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-kertas-garis bg-kertas-gading/70 text-xs uppercase tracking-wider text-tinta-abu">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="px-4 py-3 font-semibold whitespace-nowrap">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-kertas-garis/80 bg-kertas-putih">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
