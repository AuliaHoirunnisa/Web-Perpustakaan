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
@endif
