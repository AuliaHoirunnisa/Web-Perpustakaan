@props(['variant' => 'reading-nook'])

@if($variant === 'reading-nook')
    {{-- Ilustrasi Ruang Baca Desa: cerah, penuh warna hangat, tanpa robot & tanpa emoji --}}
    <svg {{ $attributes->merge(['viewBox' => '0 0 460 340', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
        {{-- Latar jendela lengkung cerah --}}
        <path d="M50 296V148C50 66 124 18 230 18C336 18 410 66 410 148V296H50Z" fill="#E4F3FB" stroke="#2B8CBE" stroke-width="3"/>
        <circle cx="330" cy="96" r="38" fill="#FFF4DC"/>
        <circle cx="330" cy="96" r="25" fill="#F4A62A"/>

        {{-- Bukit hijau lembut di luar jendela --}}
        <path d="M52 248C105 205 170 215 230 242C290 268 355 215 408 235V294H52V248Z" fill="#BFE7D2"/>

        {{-- Tanaman daun segar di pot terakota --}}
        <path d="M88 282C88 232 108 188 126 160" stroke="#1E7A66" stroke-width="4.5" stroke-linecap="round"/>
        <path d="M96 232C70 226 62 200 78 186C94 174 110 202 96 232Z" fill="#3BA160"/>
        <path d="M110 198C136 192 146 168 128 154C112 142 98 170 110 198Z" fill="#1E7A66"/>
        <path d="M72 280H122L115 310H79L72 280Z" fill="#EA6A47" stroke="#1F292E" stroke-width="2.5" stroke-linejoin="round"/>

        {{-- Papan rak kayu hangat --}}
        <rect x="24" y="296" width="412" height="18" rx="9" fill="#D4AE7A" stroke="#1F292E" stroke-width="2.5"/>

        {{-- Jajaran buku warna-warni di rak --}}
        <rect x="136" y="184" width="32" height="112" rx="5" fill="#2B8CBE" stroke="#1F292E" stroke-width="2.5"/>
        <rect x="142" y="202" width="20" height="7" rx="2" fill="#FFFFFF"/>
        <rect x="170" y="164" width="36" height="132" rx="5" fill="#F4A62A" stroke="#1F292E" stroke-width="2.5"/>
        <rect x="177" y="184" width="22" height="28" rx="3" fill="#FFFFFF"/>
        <rect x="208" y="192" width="30" height="104" rx="5" fill="#EA6A47" stroke="#1F292E" stroke-width="2.5"/>
        <circle cx="223" cy="216" r="6" fill="#FFF4DC"/>

        {{-- Buku miring bersandar --}}
        <g transform="rotate(-10 255 240)">
            <rect x="242" y="182" width="30" height="114" rx="5" fill="#8B5E9B" stroke="#1F292E" stroke-width="2.5"/>
            <rect x="248" y="202" width="18" height="8" rx="2" fill="#F4A62A"/>
        </g>

        {{-- Buku cerita terbuka besar di depan --}}
        <path d="M236 264C236 244 254 232 280 232H312V296H246C240 296 236 290 236 282V264Z" fill="#FFFFFF" stroke="#1F292E" stroke-width="2.5"/>
        <path d="M388 264C388 244 370 232 344 232H312V296H378C384 296 388 290 388 282V264Z" fill="#FAF8F3" stroke="#1F292E" stroke-width="2.5"/>
        <path d="M254 252H294M254 266H290M254 280H280" stroke="#2B8CBE" stroke-width="3" stroke-linecap="round"/>
        <path d="M330 252H370M330 266H366M330 280H354" stroke="#1E7A66" stroke-width="3" stroke-linecap="round"/>
        <path d="M312 232V310L321 302L330 310V232H312Z" fill="#EA6A47" stroke="#1F292E" stroke-width="2.2" stroke-linejoin="round"/>

        {{-- Aksen bintang kompas cerah --}}
        <path d="M126 98L131 110L143 115L131 120L126 132L121 120L109 115L121 110L126 98Z" fill="#F4A62A"/>
        <circle cx="178" cy="78" r="6" fill="#EA6A47" opacity="0.8"/>
        <circle cx="378" cy="162" r="7" fill="#3BA160" opacity="0.75"/>
    </svg>
@elseif($variant === 'open-book')
    <svg {{ $attributes->merge(['viewBox' => '0 0 132 104', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
        <rect x="8" y="20" width="116" height="72" rx="14" fill="#FFF4DC" stroke="#F4A62A" stroke-width="2.5"/>
        <path d="M20 26C20 20 26 16 35 16H66V80H26C22 80 20 77 20 73V26Z" fill="#FFFFFF" stroke="#1F292E" stroke-width="2.5"/>
        <path d="M112 26C112 20 106 16 97 16H66V80H106C110 80 112 77 112 73V26Z" fill="#E4F3FB" stroke="#1F292E" stroke-width="2.5"/>
        <path d="M34 34H54M34 45H52M34 56H48" stroke="#1E7A66" stroke-width="3" stroke-linecap="round"/>
        <path d="M78 34H98M78 45H96M78 56H90" stroke="#EA6A47" stroke-width="3" stroke-linecap="round"/>
        <path d="M66 16V90L73 83L80 90V16H66Z" fill="#F4A62A" stroke="#1F292E" stroke-width="2" stroke-linejoin="round"/>
    </svg>
@elseif($variant === 'books-stack')
    <svg {{ $attributes->merge(['viewBox' => '0 0 160 94', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
        <rect x="14" y="56" width="132" height="24" rx="6" fill="#2B8CBE" stroke="#1F292E" stroke-width="2.5"/>
        <rect x="28" y="64" width="44" height="8" rx="2" fill="#FFFFFF"/>
        <rect x="24" y="32" width="112" height="24" rx="6" fill="#F4A62A" stroke="#1F292E" stroke-width="2.5"/>
        <rect x="86" y="40" width="34" height="8" rx="2" fill="#FFFFFF"/>
        <rect x="38" y="8" width="88" height="24" rx="6" fill="#EA6A47" stroke="#1F292E" stroke-width="2.5"/>
        <path d="M54 8V38L60 32L66 38V8H54Z" fill="#FFFFFF" stroke="#1F292E" stroke-width="2"/>
    </svg>
@elseif($variant === 'hero-backdrop')
    {{-- Latar ilustrasi buku & rak beranda bernuansa pinus-emas yang menyatu lembut --}}
    <svg {{ $attributes->merge(['viewBox' => '0 0 1200 520', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
        {{-- Lengkungan jendela ruang baca di tengah-belakang --}}
        <path d="M360 490V215C360 95 468 24 600 24C732 24 840 95 840 215V490" stroke="#9FE0CC" stroke-opacity="0.16" stroke-width="3"/>
        <circle cx="885" cy="112" r="56" fill="#F4A62A" fill-opacity="0.10"/>
        <circle cx="885" cy="112" r="34" fill="#F4A62A" fill-opacity="0.14"/>

        {{-- Rak & jajaran buku kiri --}}
        <g opacity="0.22">
            <rect x="48" y="340" width="230" height="12" rx="6" fill="#A6E3CF"/>
            <rect x="68" y="232" width="32" height="108" rx="6" fill="#E3F5EF" stroke="#B7EBDA" stroke-width="2"/>
            <rect x="106" y="206" width="38" height="134" rx="6" fill="#F4A62A" fill-opacity="0.55" stroke="#FCD78C" stroke-width="2"/>
            <rect x="150" y="244" width="30" height="96" rx="6" fill="#9FE0CC" stroke="#D2F4E9" stroke-width="2"/>
            <g transform="rotate(-11 205 280)">
                <rect x="190" y="220" width="32" height="120" rx="6" fill="#E3F5EF" stroke="#B7EBDA" stroke-width="2"/>
            </g>
        </g>

        {{-- Buku terbuka besar dan jajaran buku di sisi kanan --}}
        <g opacity="0.24">
            <rect x="915" y="370" width="236" height="12" rx="6" fill="#A6E3CF"/>
            <path d="M936 336C936 312 958 298 988 298H1028V370H948C940 370 936 364 936 355V336Z" fill="#E3F5EF" stroke="#C5EFE0" stroke-width="2.5"/>
            <path d="M1120 336C1120 312 1098 298 1068 298H1028V370H1108C1116 370 1120 364 1120 355V336Z" fill="#C7EDE0" stroke="#C5EFE0" stroke-width="2.5"/>
            <path d="M956 320H1004M956 336H998M1050 320H1098M1050 336H1090" stroke="#155C4D" stroke-width="3" stroke-linecap="round"/>
            <path d="M1028 298V384L1038 375L1048 384V298H1028Z" fill="#F4A62A"/>

            <rect x="960" y="182" width="112" height="22" rx="6" fill="#9FE0CC" stroke="#D2F4E9" stroke-width="2"/>
            <rect x="976" y="160" width="84" height="22" rx="6" fill="#F4A62A" fill-opacity="0.6" stroke="#FCD78C" stroke-width="2"/>
        </g>

        {{-- Aksen bintang literasi halus --}}
        <path d="M275 112L281 126L295 132L281 138L275 152L269 138L255 132L269 126L275 112Z" fill="#F4A62A" fill-opacity="0.32"/>
        <circle cx="930" cy="235" r="7" fill="#A6E3CF" fill-opacity="0.32"/>
        <circle cx="315" cy="402" r="9" fill="#F4A62A" fill-opacity="0.22"/>
    </svg>
@endif
