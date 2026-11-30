<div style="margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 10px; width: 100%;">
    <!-- Quick Credentials Hint for local development -->
    <div style="padding: 10px 14px; background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 12px; font-size: 11px; color: #312e81; display: flex; align-items: center; justify-content: space-between; text-align: left; gap: 8px;">
        <div>
            <div style="font-weight: 700; color: #1e1b4b; text-transform: uppercase; letter-spacing: 0.05em; font-size: 10px; display: flex; align-items: center; gap: 6px;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                Akses Administrator
            </div>
            <div style="margin-top: 3px; font-size: 11px; color: #4338ca;">
                <span style="color: #64748b;">Email:</span> <code style="font-family: monospace; background: #ffffff; padding: 1px 6px; border-radius: 4px; color: #312e81; border: 1px solid #e0e7ff;">admin@toko.com</code>
                <span style="margin: 0 4px; color: #818cf8;">&bull;</span>
                <span style="color: #64748b;">Pass:</span> <code style="font-family: monospace; background: #ffffff; padding: 1px 6px; border-radius: 4px; color: #312e81; border: 1px solid #e0e7ff;">password</code>
            </div>
        </div>
        <span style="font-size: 9px; font-weight: 800; background: #ffffff; color: #4f46e5; border: 1px solid #c7d2fe; padding: 3px 7px; border-radius: 6px; white-space: nowrap;">
            Default
        </span>
    </div>

    <!-- Back to Store Link -->
    <a href="{{ route('home') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-size: 12px; font-weight: 700; color: #475569; text-decoration: none; padding: 8px 16px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; transition: all 0.2s;" onmouseover="this.style.color='#4f46e5'; this.style.background='#eef2ff'; this.style.borderColor='#c7d2fe';" onmouseout="this.style.color='#475569'; this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0';">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        <span>Kembali ke Halaman Toko</span>
    </a>
</div>
